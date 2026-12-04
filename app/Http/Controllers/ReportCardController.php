<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\AcademicYear;
use App\Models\Generus;
use App\Models\ReportCard;
use App\Models\Semester;
use App\Support\ListFilter;
use App\Support\ReportCardScores;
use App\Support\Sheets\ReportCardSheet;
use App\Support\StudentScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportCardController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = ReportCard::with(['generus', 'academicYear', 'semester'])->latest();
        ListFilter::search($query, $request, ['generus.full_name']);
        ListFilter::equals($query, $request, ['tahun' => 'academic_year_id', 'semester' => 'semester_id', 'predikat' => 'predicate']);

        return view('report-cards.index', [
            'reportCards' => StudentScope::limit($query, StudentScope::viewIds($request->user(), 'manage-report-cards'))->paginate(25)->withQueryString(),
            'predicateOptions' => ReportCard::query()->whereNotNull('predicate')->distinct()->orderBy('predicate')->pluck('predicate', 'predicate')->all(),
            ...$this->formOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReportCard($request);

        ReportCard::create($validated);

        ReportCardScores::recalculate((int) $validated['generus_id'], (int) $validated['academic_year_id'], (int) $validated['semester_id']);

        return redirect()->route('report-cards.index')->with('success', 'Rapor berhasil ditambahkan.');
    }

    public function edit(ReportCard $reportCard): View
    {
        $this->authorizeRecord($reportCard);

        return view('report-cards.edit', [
            'reportCard' => $reportCard,
            ...$this->formOptions(),
        ]);
    }

    public function update(Request $request, ReportCard $reportCard): RedirectResponse
    {
        $this->authorizeRecord($reportCard);

        $validated = $this->validateReportCard($request, $reportCard);

        $reportCard->update($validated);

        ReportCardScores::recalculate((int) $validated['generus_id'], (int) $validated['academic_year_id'], (int) $validated['semester_id']);

        return redirect()->route('report-cards.index')->with('success', 'Rapor berhasil diperbarui.');
    }

    public function destroy(ReportCard $reportCard): RedirectResponse
    {
        $this->authorizeRecord($reportCard);

        $reportCard->delete();

        return redirect()->route('report-cards.index')->with('success', 'Rapor berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'generus' => StudentScope::limit(Generus::query(), $this->studentIds(), 'id')->get(),
            'academicYears' => AcademicYear::where('is_active', true)->get(),
            'semesters' => Semester::where('is_active', true)->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validateReportCard(Request $request, ?ReportCard $reportCard = null): array
    {
        return $request->validate([
            'generus_id' => [
                'required',
                StudentScope::existsRule($request->user(), 'manage-report-cards'),
                Rule::unique('report_cards')
                    ->where('academic_year_id', $request->input('academic_year_id'))
                    ->where('semester_id', $request->input('semester_id'))
                    ->ignore($reportCard?->id),
            ],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'predicate' => ['nullable', 'string', 'max:10'],
            'recommendation' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string'],
        ], [
            'generus_id.unique' => 'Generus ini sudah memiliki rapor untuk tahun ajaran dan semester tersebut.',
        ]);
    }

    private function studentIds(): ?array
    {
        return StudentScope::manageIds(request()->user(), 'manage-report-cards');
    }

    private function authorizeRecord(ReportCard $reportCard): void
    {
        StudentScope::authorize(request()->user(), 'manage-report-cards', $reportCard->generus_id);
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->exportSheet(new ReportCardSheet($request->user()));
    }
}
