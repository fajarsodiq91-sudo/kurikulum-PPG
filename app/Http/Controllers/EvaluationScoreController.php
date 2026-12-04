<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\Evaluation;
use App\Models\EvaluationScore;
use App\Models\Generus;
use App\Support\ListFilter;
use App\Support\Sheets\EvaluationScoreSheet;
use App\Support\StudentScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EvaluationScoreController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = EvaluationScore::with(['evaluation', 'generus'])->latest();
        ListFilter::search($query, $request, ['generus.full_name', 'evaluation.title']);
        ListFilter::equals($query, $request, ['evaluasi' => 'evaluation_id', 'grade_filter' => 'grade']);

        return view('evaluation-scores.index', [
            'scores' => StudentScope::limit($query, StudentScope::viewIds($request->user(), 'manage-evaluations'))->paginate(25)->withQueryString(),
            'gradeOptions' => EvaluationScore::query()->whereNotNull('grade')->distinct()->orderBy('grade')->pluck('grade', 'grade')->all(),
            ...$this->formOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        EvaluationScore::create($this->validateScore($request));

        return redirect()->route('evaluation-scores.index')->with('success', 'Skor evaluasi berhasil ditambahkan.');
    }

    public function edit(EvaluationScore $evaluationScore): View
    {
        $this->authorizeRecord($evaluationScore);

        return view('evaluation-scores.edit', [
            'score' => $evaluationScore,
            ...$this->formOptions($evaluationScore),
        ]);
    }

    public function update(Request $request, EvaluationScore $evaluationScore): RedirectResponse
    {
        $this->authorizeRecord($evaluationScore);

        $evaluationScore->update($this->validateScore($request, $evaluationScore));

        return redirect()->route('evaluation-scores.index')->with('success', 'Skor evaluasi berhasil diperbarui.');
    }

    public function destroy(EvaluationScore $evaluationScore): RedirectResponse
    {
        $this->authorizeRecord($evaluationScore);

        $evaluationScore->delete();

        return redirect()->route('evaluation-scores.index')->with('success', 'Skor evaluasi berhasil dihapus.');
    }

    /**
     * Active generus, plus the one already linked to the score being edited.
     *
     * @return array<string, mixed>
     */
    private function formOptions(?EvaluationScore $score = null): array
    {
        return [
            'evaluations' => Evaluation::latest()->get(),
            'generus' => StudentScope::limit(Generus::where('status', 'active')
                ->when($score, fn (Builder $query) => $query->orWhere('id', $score->generus_id)), $this->studentIds(), 'id')
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validateScore(Request $request, ?EvaluationScore $score = null): array
    {
        return $request->validate([
            'evaluation_id' => ['required', 'exists:evaluations,id'],
            'generus_id' => [
                'required',
                StudentScope::existsRule($request->user(), 'manage-evaluations'),
                Rule::unique('evaluation_scores')
                    ->where('evaluation_id', $request->input('evaluation_id'))
                    ->ignore($score?->id),
            ],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'grade' => ['required', 'string', 'max:10'],
            'notes' => ['nullable', 'string'],
        ], [
            'generus_id.unique' => 'Generus ini sudah memiliki nilai untuk evaluasi tersebut.',
        ]);
    }

    private function studentIds(): ?array
    {
        return StudentScope::manageIds(request()->user(), 'manage-evaluations');
    }

    private function authorizeRecord(EvaluationScore $score): void
    {
        StudentScope::authorize(request()->user(), 'manage-evaluations', $score->generus_id);
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->exportSheet(new EvaluationScoreSheet($request->user()));
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new EvaluationScoreSheet($request->user()));
    }
}
