<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\AcademicYear;
use App\Models\Generus;
use App\Models\Milestone;
use App\Models\Semester;
use App\Support\ListFilter;
use App\Support\Sheets\MilestoneSheet;
use App\Support\StudentScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MilestoneController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = Milestone::with(['generus', 'academicYear', 'semester'])->latest();
        ListFilter::search($query, $request, ['title', 'generus.full_name']);
        ListFilter::equals($query, $request, ['tahun' => 'academic_year_id', 'semester' => 'semester_id', 'status_milestone' => 'status']);

        return view('milestones.index', [
            'milestones' => StudentScope::limit($query, StudentScope::viewIds($request->user(), 'manage-milestones'))->paginate(25)->withQueryString(),
            'generus' => StudentScope::limit(Generus::query(), $this->studentIds(), 'id')->get(),
            'academicYears' => AcademicYear::where('is_active', true)->get(),
            'semesters' => Semester::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'generus_id' => ['required', StudentScope::existsRule($request->user(), 'manage-milestones')],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'achievement_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        Milestone::create($validated);

        return redirect()->route('milestones.index')->with('success', 'Milestone berhasil ditambahkan.');
    }

    private function studentIds(): ?array
    {
        return StudentScope::manageIds(request()->user(), 'manage-milestones');
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->exportSheet(new MilestoneSheet($request->user()));
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new MilestoneSheet($request->user()));
    }
}
