<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\FollowUp;
use App\Models\Generus;
use App\Models\Teacher;
use App\Support\ListFilter;
use App\Support\Sheets\FollowUpSheet;
use App\Support\StudentScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FollowUpController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = FollowUp::with(['generus', 'teacher'])->latest();
        ListFilter::search($query, $request, ['title', 'generus.full_name']);
        ListFilter::equals($query, $request, ['prioritas' => 'priority', 'status_tindak' => 'status', 'guru' => 'teacher_id']);

        return view('follow-ups.index', [
            'followUps' => StudentScope::limit($query, StudentScope::viewIds($request->user(), 'manage-follow-ups'))->paginate(25)->withQueryString(),
            'generus' => StudentScope::limit(Generus::query(), $this->studentIds(), 'id')->get(),
            'teachers' => Teacher::where('status', 'active')
                ->when($this->isTeacherRestricted(), fn ($query) => $query->whereKey(request()->user()->teacher_id))
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->isTeacherRestricted()) {
            $request->merge(['teacher_id' => $request->user()->teacher_id]);
        }

        $validated = $request->validate([
            'generus_id' => ['required', StudentScope::existsRule($request->user(), 'manage-follow-ups')],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'title' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'string', 'max:20'],
            'follow_up_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'next_action' => ['nullable', 'string'],
        ]);

        FollowUp::create($validated);

        return redirect()->route('follow-ups.index')->with('success', 'Follow up berhasil ditambahkan.');
    }

    private function studentIds(): ?array
    {
        return StudentScope::manageIds(request()->user(), 'manage-follow-ups');
    }

    private function isTeacherRestricted(): bool
    {
        return request()->user()?->teacher_id !== null && $this->studentIds() !== null;
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->exportSheet(new FollowUpSheet($request->user()));
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new FollowUpSheet($request->user()));
    }
}
