<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\ActivityExecution;
use App\Models\ActivitySchedule;
use App\Support\ListFilter;
use App\Support\Sheets\ActivityExecutionSheet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ActivityExecutionController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = ActivityExecution::with('activitySchedule')->latest();
        ListFilter::search($query, $request, ['activitySchedule.title', 'outcome']);
        ListFilter::equals($query, $request, ['kegiatan' => 'activity_schedule_id', 'status_pelaksanaan' => 'status']);

        return view('activity-executions.index', [
            'activityExecutions' => $query->paginate(25)->withQueryString(),
            'activitySchedules' => ActivitySchedule::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activity_schedule_id' => ['required', 'exists:activity_schedules,id'],
            'actual_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
            'attendance_count' => ['required', 'integer', 'min:0'],
            'outcome' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        ActivityExecution::create($validated);

        return redirect()->route('activity-executions.index')->with('success', 'Pelaksanaan kegiatan berhasil dicatat.');
    }

    public function export(): BinaryFileResponse
    {
        return $this->exportSheet(new ActivityExecutionSheet);
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new ActivityExecutionSheet);
    }
}
