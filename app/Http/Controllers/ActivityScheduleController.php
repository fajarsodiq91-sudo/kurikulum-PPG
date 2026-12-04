<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\ActivitySchedule;
use App\Models\ActivityType;
use App\Support\ListFilter;
use App\Support\Sheets\ActivityScheduleSheet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ActivityScheduleController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = ActivitySchedule::with('organizationUnit')->latest();
        ListFilter::search($query, $request, ['title', 'location']);
        ListFilter::equals($query, $request, ['jenis' => 'type', 'status_jadwal' => 'status']);

        return view('activity-schedules.index', [
            'activitySchedules' => $query->paginate(25)->withQueryString(),
            'activityTypes' => ActivityType::query()->where('is_active', true)->ordered()->get(),
            'typeLabels' => ActivityType::labels(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        ActivitySchedule::create($this->validatedSchedule($request));

        return redirect()->route('activity-schedules.index')->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function update(Request $request, ActivitySchedule $activitySchedule): RedirectResponse
    {
        $activitySchedule->update($this->validatedSchedule($request, $activitySchedule));

        return redirect()->route('activity-schedules.index')->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroy(ActivitySchedule $activitySchedule): RedirectResponse
    {
        if ($activitySchedule->executions()->exists()) {
            return back()->withErrors(['activity_schedule' => 'Jadwal "'.$activitySchedule->title.'" tidak dapat dihapus karena sudah memiliki catatan Pelaksanaan Program. Hapus catatan pelaksanaannya terlebih dahulu.']);
        }

        $activitySchedule->delete();

        return redirect()->route('activity-schedules.index')->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedSchedule(Request $request, ?ActivitySchedule $existing = null): array
    {
        $allowedTypes = ActivityType::query()->where('is_active', true)->pluck('code')
            ->when($existing, fn ($codes) => $codes->push($existing->type))
            ->unique()->all();

        $validated = $request->validate([
            'organization_unit_id' => ['nullable', 'exists:organization_units,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:50', Rule::in($allowedTypes)],
            'scheduled_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:scheduled_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'show_on_landing' => ['nullable', 'boolean'],
        ]);

        return [...$validated, 'show_on_landing' => $request->boolean('show_on_landing')];
    }

    public function toggleLanding(ActivitySchedule $activitySchedule): RedirectResponse
    {
        $activitySchedule->update(['show_on_landing' => ! $activitySchedule->show_on_landing]);

        return back()->with('success', $activitySchedule->show_on_landing
            ? 'Jadwal "'.$activitySchedule->title.'" sekarang tampil di landing page.'
            : 'Jadwal "'.$activitySchedule->title.'" tidak lagi tampil di landing page.');
    }

    public function export(): BinaryFileResponse
    {
        return $this->exportSheet(new ActivityScheduleSheet);
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new ActivityScheduleSheet);
    }
}
