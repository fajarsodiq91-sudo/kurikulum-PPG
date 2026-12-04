<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\AcademicYear;
use App\Models\Generus;
use App\Models\GradeScale;
use App\Models\Group;
use App\Models\Munaqosah;
use App\Models\MunaqosahSchedule;
use App\Models\Semester;
use App\Support\ListFilter;
use App\Support\Sheets\MunaqosahSheet;
use App\Support\StudentScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MunaqosahController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = Munaqosah::with(['generus', 'academicYear', 'semester'])->latest();
        ListFilter::search($query, $request, ['title', 'generus.full_name']);
        ListFilter::equals($query, $request, ['tahun' => 'academic_year_id', 'semester' => 'semester_id', 'tipe' => 'type', 'keputusan' => 'decision']);

        return view('munaqosahs.index', [
            'munaqosahs' => StudentScope::limit($query, StudentScope::viewIds($request->user(), Munaqosah::MANAGE_PERMISSION))->paginate(25)->withQueryString(),
            ...$this->formOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMunaqosah($request);
        $generus = Generus::findOrFail($validated['generus_id']);

        $this->ensureScheduleIsOpen($validated['type'], $generus->learning_class_id, $validated['academic_year_id'], $validated['semester_id']);

        Munaqosah::create($this->applyGradeScale(['class_grade_id' => $generus->learning_class_id, ...$validated]));

        return redirect()->route('munaqosahs.index')->with('success', 'Munaqosah berhasil ditambahkan.');
    }

    public function edit(Munaqosah $munaqosah): View
    {
        $this->authorizeRecord($munaqosah);

        return view('munaqosahs.edit', [
            'munaqosah' => $munaqosah,
            ...$this->formOptions(),
        ]);
    }

    public function update(Request $request, Munaqosah $munaqosah): RedirectResponse
    {
        $this->authorizeRecord($munaqosah);

        $validated = $this->validateMunaqosah($request, $munaqosah);
        $generus = Generus::findOrFail($validated['generus_id']);

        if ($munaqosah->munaqosah_acceleration_request_id === null) {
            $this->ensureScheduleIsOpen($validated['type'], $generus->learning_class_id, $validated['academic_year_id'], $validated['semester_id']);
        }

        $munaqosah->update($this->applyGradeScale(['class_grade_id' => $generus->learning_class_id, ...$validated]));

        return redirect()->route('munaqosahs.index')->with('success', 'Munaqosah berhasil diperbarui.');
    }

    public function destroy(Munaqosah $munaqosah): RedirectResponse
    {
        $this->authorizeRecord($munaqosah);

        $munaqosah->delete();

        return redirect()->route('munaqosahs.index')->with('success', 'Munaqosah berhasil dihapus.');
    }

    /**
     * One kelompok's munaqosah sheet for a given year, semester, and type: every generus in
     * the group with a score input, prefilled when already recorded.
     */
    public function batch(Request $request): View
    {
        $user = $request->user();

        $groups = Group::where('is_active', true)->manageableBy($user, Munaqosah::MANAGE_PERMISSION)->with('village')->orderBy('name')->get();

        $group = $request->filled('group_id')
            ? $groups->firstWhere('id', $request->integer('group_id'))
            : null;

        $academicYearId = $request->integer('academic_year_id') ?: null;
        $semesterId = $request->integer('semester_id') ?: null;
        $type = $request->string('type')->value() ?: 'semester-final';

        $roster = $group?->rosterFor($user, Munaqosah::MANAGE_PERMISSION)->get() ?? collect();

        $existing = $academicYearId && $semesterId
            ? Munaqosah::where('academic_year_id', $academicYearId)
                ->where('semester_id', $semesterId)
                ->where('type', $type)
                ->whereIn('generus_id', $roster->pluck('id'))
                ->get()
                ->keyBy('generus_id')
            : collect();

        $openClassGradeIds = ($academicYearId && $semesterId)
            ? MunaqosahSchedule::where('academic_year_id', $academicYearId)
                ->where('semester_id', $semesterId)
                ->where('type', $type)
                ->where('is_open', true)
                ->pluck('class_grade_id')
                ->all()
            : [];

        return view('munaqosahs.batch', [
            'groups' => $groups,
            'group' => $group,
            'roster' => $roster,
            'existing' => $existing,
            'academicYearId' => $academicYearId,
            'semesterId' => $semesterId,
            'type' => $type,
            'openClassGradeIds' => $openClassGradeIds,
            'academicYears' => AcademicYear::where('is_active', true)->get(),
            'semesters' => Semester::where('is_active', true)->get(),
        ]);
    }

    public function saveBatch(Request $request): RedirectResponse
    {
        $user = $request->user();

        $manageableGroupIds = Group::where('is_active', true)->manageableBy($user, Munaqosah::MANAGE_PERMISSION)->pluck('id')->all();

        $validated = $request->validate([
            'group_id' => ['required', Rule::in($manageableGroupIds)],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'type' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'scores' => ['nullable', 'array'],
            'scores.*.score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'scores.*.result' => ['nullable', 'string', 'max:50'],
            'scores.*.decision' => ['nullable', Rule::in([Munaqosah::DECISION_NAIK, Munaqosah::DECISION_TINGGAL])],
            'scores.*.status' => ['required', 'string', 'max:50'],
            'scores.*.notes' => ['nullable', 'string'],
        ]);

        $group = Group::findOrFail($validated['group_id']);
        $roster = $group->rosterFor($user, Munaqosah::MANAGE_PERMISSION)->get()->keyBy('id');

        foreach ($validated['scores'] ?? [] as $generusId => $entry) {
            $generus = $roster->get((int) $generusId);

            abort_if($generus === null, 422, 'Generus tidak termasuk dalam kelompok yang dipilih.');

            if (blank($entry['score'] ?? null) && blank($entry['result'] ?? null) && blank($entry['decision'] ?? null)) {
                continue;
            }

            $this->ensureScheduleIsOpen($validated['type'], $generus->learning_class_id, $validated['academic_year_id'], $validated['semester_id']);

            $data = $this->applyGradeScale([
                'title' => $validated['title'],
                'type' => $validated['type'],
                'class_grade_id' => $generus->learning_class_id,
                'score' => $entry['score'] ?? null,
                'result' => $entry['result'] ?? null,
                'decision' => $entry['decision'] ?? null,
                'status' => $entry['status'],
                'notes' => $entry['notes'] ?? null,
            ]);

            Munaqosah::updateOrCreate(
                [
                    'generus_id' => (int) $generusId,
                    'academic_year_id' => $validated['academic_year_id'],
                    'semester_id' => $validated['semester_id'],
                    'type' => $validated['type'],
                ],
                $data,
            );
        }

        return redirect()->route('munaqosahs.batch', $request->only(['group_id', 'academic_year_id', 'semester_id', 'type']))
            ->with('success', 'Nilai munaqosah kelompok berhasil disimpan.');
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
    private function validateMunaqosah(Request $request, ?Munaqosah $munaqosah = null): array
    {
        return $request->validate([
            'generus_id' => [
                'required',
                StudentScope::existsRule($request->user(), Munaqosah::MANAGE_PERMISSION),
                Rule::unique('munaqosahs')
                    ->where('academic_year_id', $request->input('academic_year_id'))
                    ->where('semester_id', $request->input('semester_id'))
                    ->where('type', $request->input('type'))
                    ->ignore($munaqosah?->id),
            ],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:50'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'result' => ['nullable', 'string', 'max:50'],
            'decision' => ['nullable', Rule::in([Munaqosah::DECISION_NAIK, Munaqosah::DECISION_TINGGAL])],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ], [
            'generus_id.unique' => 'Generus ini sudah memiliki munaqosah untuk tahun ajaran, semester, dan tipe tersebut.',
        ]);
    }

    /**
     * Gates munaqosah type=semester-final: a Pelaksana Kelompok may only record one once PPG
     * Daerah has opened that kelas KBM's munaqosah schedule for this semester. Other types
     * (remedial, etc.) aren't gated; akselerasi is handled separately via an approved request,
     * never through this check.
     */
    private function ensureScheduleIsOpen(string $type, ?int $classGradeId, int $academicYearId, int $semesterId): void
    {
        if ($type !== Munaqosah::TYPE_SEMESTER_FINAL) {
            return;
        }

        if ($classGradeId === null) {
            throw ValidationException::withMessages(['type' => 'Generus ini belum memiliki kelas KBM, sehingga tidak bisa dinilai munaqosah semester.']);
        }

        $isOpen = MunaqosahSchedule::where('class_grade_id', $classGradeId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester_id', $semesterId)
            ->where('type', Munaqosah::TYPE_SEMESTER_FINAL)
            ->where('is_open', true)
            ->exists();

        if (! $isOpen) {
            throw ValidationException::withMessages(['type' => 'Munaqosah semester untuk kelas KBM generus ini belum dibuka oleh PPG Daerah.']);
        }
    }

    /**
     * Fills in the letter grade and its description from the score when the result was left blank.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function applyGradeScale(array $validated): array
    {
        if (blank($validated['result'] ?? null) && filled($validated['score'] ?? null)) {
            $scale = GradeScale::resolve((float) $validated['score']);

            if ($scale) {
                $validated['result'] = $scale->grade;
                $validated['grade_scale_id'] = $scale->id;
                $validated['grade_description'] = $scale->description;
            }
        }

        return $validated;
    }

    private function studentIds(): ?array
    {
        return StudentScope::manageIds(request()->user(), Munaqosah::MANAGE_PERMISSION);
    }

    private function authorizeRecord(Munaqosah $munaqosah): void
    {
        StudentScope::authorize(request()->user(), Munaqosah::MANAGE_PERMISSION, $munaqosah->generus_id);
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->exportSheet(new MunaqosahSheet($request->user()));
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new MunaqosahSheet($request->user()));
    }
}
