<?php

namespace App\Http\Controllers;

use App\Models\Musyawaroh;
use App\Models\MusyawarohAttendee;
use App\Models\Notulen;
use App\Models\User;
use App\Notifications\MusyawarohInvited;
use App\Notifications\MusyawarohNotulenSent;
use App\Support\ListFilter;
use App\Support\MusyawarohHierarchy;
use App\Support\TaskHierarchy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class MusyawarohController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $musyawarohs = ListFilter::search(Musyawaroh::visibleTo($user), $request, ['title', 'location'])
            ->when($request->filled('bulan'), fn ($query) => $query->whereBetween('meeting_date', [
                $request->date('bulan', 'Y-m')?->startOfMonth()->toDateString(),
                $request->date('bulan', 'Y-m')?->endOfMonth()->toDateString(),
            ]))
            ->with(['createdBy', 'attendees', 'notulens'])
            ->latest('meeting_date')
            ->latest('id')
            ->get();

        return view('musyawaroh.index', [
            'musyawarohs' => $musyawarohs,
            'monthOptions' => Musyawaroh::visibleTo($user)->whereNotNull('meeting_date')->pluck('meeting_date')
                ->map(fn ($date) => Carbon::parse($date))
                ->sortDesc()
                ->mapWithKeys(fn ($date) => [$date->format('Y-m') => $date->translatedFormat('F Y')])
                ->all(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('musyawaroh.create', [
            'tree' => MusyawarohHierarchy::treeFor($request->user()),
            'defaultMeetingDate' => $request->string('meeting_date')->value() ?: null,
            'bucketSuggestions' => TaskHierarchy::bucketSuggestionsFor($request->user()),
            'defaultCollapsed' => $this->defaultCollapsedFor($request->user()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $allowedUserIds = MusyawarohHierarchy::allowedUserIds($user);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'meeting_date' => ['nullable', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'reminder_at' => ['nullable', 'date'],
            'invitees' => ['nullable', 'array'],
            'invitees.*' => ['nullable', 'boolean'],
            'manual_names' => ['nullable', 'array'],
            'manual_names.*' => ['nullable', 'string', 'max:255'],
        ]);

        $musyawaroh = Musyawaroh::create([
            'title' => $validated['title'] ?? null,
            'meeting_date' => $validated['meeting_date'] ?? now()->toDateString(),
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'location' => $validated['location'] ?? null,
            'reminder_at' => $validated['reminder_at'] ?? null,
            'created_by_id' => $user->id,
        ]);

        $invitedUserIds = [];

        foreach ($validated['invitees'] ?? [] as $userId => $invited) {
            if (! $invited || ! in_array((int) $userId, $allowedUserIds, true)) {
                continue;
            }

            MusyawarohAttendee::create([
                'musyawaroh_id' => $musyawaroh->id,
                'user_id' => (int) $userId,
                'status' => MusyawarohAttendee::STATUS_DIUNDANG,
            ]);

            $invitedUserIds[] = (int) $userId;
        }

        foreach (array_filter($validated['manual_names'] ?? []) as $manualName) {
            MusyawarohAttendee::create([
                'musyawaroh_id' => $musyawaroh->id,
                'manual_name' => $manualName,
                'status' => MusyawarohAttendee::STATUS_DIUNDANG,
            ]);
        }

        if ($invitedUserIds !== []) {
            Notification::send(
                User::where('status', 'active')->whereIn('id', $invitedUserIds)->get(),
                new MusyawarohInvited($musyawaroh),
            );
        }

        return redirect()->route('musyawaroh.show', $musyawaroh)->with('success', 'Musyawaroh berhasil dibuat dan undangan terkirim.');
    }

    public function show(Request $request, Musyawaroh $musyawaroh): View
    {
        abort_unless($musyawaroh->isVisibleTo($request->user()), 403);

        $musyawaroh->load(['createdBy', 'attendees.user', 'notulens.createdBy', 'notulens.checkedBy', 'notulens.task.assignees']);

        $existingAttendeeIds = $musyawaroh->attendees->pluck('user_id')->filter()->all();
        $availableMembers = MusyawarohHierarchy::allActiveMembers()
            ->reject(fn (object $member): bool => in_array($member->user_id, $existingAttendeeIds, true))
            ->values();

        return view('musyawaroh.show', [
            'musyawaroh' => $musyawaroh,
            'recipients' => TaskHierarchy::assignableRecipients($request->user()),
            'teams' => TaskHierarchy::assignableTeams($request->user()),
            'availableMembers' => $availableMembers,
        ]);
    }

    /**
     * Records someone who shows up without having been invited - another pengurus within
     * the musyawaroh's reach who wasn't on the original invite list, or someone entirely
     * outside the system (added by name only). Either way they're recorded straight as
     * hadir, since the whole point is that they turned up.
     */
    public function addAttendee(Request $request, Musyawaroh $musyawaroh): RedirectResponse
    {
        abort_unless($musyawaroh->isVisibleTo($request->user()), 403);
        abort_if($musyawaroh->isLocked(), 403, 'Daftar hadir sudah terkunci karena tanggal musyawaroh telah lewat.');

        $validated = $request->validate([
            'user_id' => ['nullable', 'integer', Rule::in(MusyawarohHierarchy::allActiveUserIds())],
            'manual_name' => ['nullable', 'string', 'max:255'],
        ]);

        $userId = $validated['user_id'] ?? null;
        $manualName = $validated['manual_name'] ?? null;

        abort_if($userId === null && blank($manualName), 422, 'Pilih nama pengurus atau isi nama manual.');

        if ($userId !== null) {
            $alreadyAttending = $musyawaroh->attendees()->where('user_id', $userId)->exists();

            abort_if($alreadyAttending, 422, 'Orang ini sudah ada di daftar hadir.');
        }

        MusyawarohAttendee::create([
            'musyawaroh_id' => $musyawaroh->id,
            'user_id' => $userId,
            'manual_name' => $userId === null ? $manualName : null,
            'status' => MusyawarohAttendee::STATUS_HADIR,
        ]);

        return redirect()->route('musyawaroh.show', $musyawaroh)->with('success', 'Peserta berhasil ditambahkan ke daftar hadir.');
    }

    public function removeAttendee(Request $request, Musyawaroh $musyawaroh, MusyawarohAttendee $attendee): RedirectResponse
    {
        abort_unless($musyawaroh->isVisibleTo($request->user()), 403);
        abort_unless($attendee->musyawaroh_id === $musyawaroh->id, 404);
        abort_if($musyawaroh->isLocked(), 403, 'Daftar hadir sudah terkunci karena tanggal musyawaroh telah lewat.');

        $attendee->delete();

        return redirect()->route('musyawaroh.show', $musyawaroh)->with('success', 'Peserta berhasil dihapus dari daftar hadir.');
    }

    /**
     * Lets the organiser change or clear when the reminder email goes out, even after the
     * musyawaroh was created. Changing the time un-sends a reminder that already went out
     * at the old time, so the new schedule actually takes effect.
     */
    public function updateReminder(Request $request, Musyawaroh $musyawaroh): RedirectResponse
    {
        abort_unless($musyawaroh->isEditableBy($request->user()), 403);

        $validated = $request->validate([
            'reminder_at' => ['nullable', 'date'],
        ]);

        $musyawaroh->update([
            'reminder_at' => $validated['reminder_at'] ?? null,
            'reminder_sent_at' => null,
        ]);

        return back()->with('success', $validated['reminder_at'] ?? null ? 'Waktu pengingat berhasil diperbarui.' : 'Pengingat dinonaktifkan.');
    }

    public function updateAttendance(Request $request, Musyawaroh $musyawaroh): RedirectResponse
    {
        abort_unless($musyawaroh->isVisibleTo($request->user()), 403);
        abort_if($musyawaroh->isLocked(), 403, 'Daftar hadir sudah terkunci karena tanggal musyawaroh telah lewat.');

        $validated = $request->validate([
            'status' => ['required', 'array'],
            'status.*' => ['required', 'string', Rule::in(MusyawarohAttendee::STATUSES)],
        ]);

        $attendeeIds = array_map('intval', array_keys($validated['status']));

        $musyawaroh->attendees()
            ->whereIn('id', $attendeeIds)
            ->get()
            ->each(fn (MusyawarohAttendee $attendee) => $attendee->update(['status' => $validated['status'][$attendee->id]]));

        return redirect()->route('musyawaroh.show', $musyawaroh)->with('success', 'Daftar hadir berhasil diperbarui.');
    }

    /**
     * Sends every still-draft notulen of this musyawaroh out together as a single resume
     * email, instead of one email per item - and locks them all as final in one go. Items
     * already sent in an earlier round are left untouched, so this can be clicked again
     * later once more drafts have piled up.
     */
    public function sendNotulen(Request $request, Musyawaroh $musyawaroh): RedirectResponse
    {
        abort_unless($musyawaroh->isEditableBy($request->user()), 403);

        $drafts = $musyawaroh->notulens()->where('status', Notulen::STATUS_DRAFT)->get();

        if ($drafts->isEmpty()) {
            return back()->with('error', 'Tidak ada notulen draft untuk dikirim.');
        }

        $drafts->each(fn (Notulen $notulen) => $notulen->update(['status' => Notulen::STATUS_FINAL, 'sent_at' => now()]));

        $actor = $request->user();
        $recipientIds = collect(MusyawarohHierarchy::allowedUserIds($musyawaroh->createdBy))
            ->merge($musyawaroh->attendees->pluck('user_id')->filter())
            ->unique()
            ->reject(fn (int $id): bool => $id === $actor->id)
            ->values()
            ->all();

        $recipients = User::whereIn('id', $recipientIds)->where('status', 'active')->get();

        try {
            Notification::send($recipients, new MusyawarohNotulenSent($musyawaroh, $drafts, $actor));
        } catch (Throwable $e) {
            Log::error('Gagal mengirim resume notulen musyawaroh.', [
                'musyawaroh_id' => $musyawaroh->id,
                'exception' => $e,
            ]);
        }

        return back()->with('success', $drafts->count().' notulen berhasil dikirim sebagai 1 resume.');
    }

    /**
     * Daerah and desa trees span several branches, so they start collapsed to avoid an
     * overwhelming wall of names; a kelompok's tree is just their own small group, so it
     * starts open.
     */
    private function defaultCollapsedFor(User $user): bool
    {
        return $user->permissionScopes(TaskHierarchy::PERMISSION)
            ->contains(fn (array $scope): bool => in_array($scope['type'], ['global', 'region', 'village'], true));
    }
}
