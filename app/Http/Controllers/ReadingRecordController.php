<?php

namespace App\Http\Controllers;

use App\Models\ClassGrade;
use App\Models\Generus;
use App\Models\Group;
use App\Models\LearningMaterial;
use App\Models\ReadingRecord;
use App\Models\Teacher;
use App\Models\Ujian;
use App\Models\User;
use App\Support\GradePromotionService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Buku Kontrol Bacaan Santri per murid. Guru langsung memilih murid kelompoknya; pengguna desa
 * memilih kelompok dulu; pengguna daerah memilih desa lalu kelompok.
 */
class ReadingRecordController extends Controller
{
    private const VIEW_PERMISSION = 'view-ujian';

    /**
     * Kode kategori RPP yang memuat materi bacaan.
     *
     * @var list<string>
     */
    private const MATERIAL_CODES = ['bacaan', 'BACA'];

    /**
     * Murid yang catatan terakhirnya lebih lama dari ini (hari) ditandai tertinggal.
     */
    private const STALE_AFTER_DAYS = 7;

    public function index(Request $request): View
    {
        $user = $request->user();
        $groups = $this->visibleGroups($user);
        $villages = $groups->pluck('village')->filter()->unique('id')->sortBy('name')->values();
        $manageableIds = $this->manageableGroupIds($user);

        $defaultGroupId = $user->teacher?->group_id
            ?? (count($manageableIds) === 1 ? $manageableIds[0] : null)
            ?? ($groups->count() === 1 ? $groups->first()->id : null);

        $villageId = $request->integer('village_id') ?: ($villages->count() === 1 ? $villages->first()->id : null);
        $groupId = $request->integer('group_id') ?: ($villageId && $request->filled('village_id') ? null : $defaultGroupId);
        $group = $groups->firstWhere('id', $groupId);
        $villageId = $group?->village_id ?? $villageId;

        $roster = $this->rosterFor($user, $group);
        $generus = $roster->firstWhere('id', $request->integer('generus_id'));
        $canManage = $group !== null && in_array($group->id, $manageableIds, true);

        $records = $generus
            ? ReadingRecord::where('generus_id', $generus->id)->orderByDesc('recorded_on')->orderByDesc('id')->paginate(30)->withQueryString()
            : null;

        $editing = $generus && $canManage && $request->filled('edit')
            ? ReadingRecord::where('generus_id', $generus->id)->find($request->integer('edit'))
            : null;

        $lastMaterial = $generus
            ? ReadingRecord::where('generus_id', $generus->id)->orderByDesc('recorded_on')->orderByDesc('id')->value('material')
            : null;

        $overview = $generus ? null : $this->latestRecordsOverview(
            $request,
            $user,
            $group ? [$group->id] : $groups->when($villageId, fn (Collection $items): Collection => $items->where('village_id', $villageId))->pluck('id')->all(),
            $groups->pluck('id')->all(),
        );

        return view('reading-records.index', [
            'overview' => $overview['students'] ?? null,
            'overviewFilters' => $overview['filters'] ?? [],
            'overviewStats' => $overview['stats'] ?? [],
            'staleAfterDays' => self::STALE_AFTER_DAYS,
            'recordCount' => $records?->total() ?? 0,
            'isTeacher' => $user->teacher_id !== null,
            'villages' => $villages,
            'villageId' => $villageId,
            'groups' => $groups->when($villageId, fn (Collection $items): Collection => $items->where('village_id', $villageId)),
            'group' => $group,
            'roster' => $roster,
            'generus' => $generus,
            'records' => $records,
            'editing' => $editing,
            'canManage' => $canManage,
            'materials' => $materials = ($generus && $canManage ? $this->materialOptions($generus, [$editing?->material]) : collect()),
            'defaultMaterial' => $this->defaultMaterial($generus, $materials, $lastMaterial),
            'teacherNames' => $generus && $canManage ? $this->teacherNamesFor($generus, $editing) : collect(),
            'defaultTeacherName' => $user->teacher?->name ?? '',
        ]);
    }

    public function print(Request $request, Generus $generus): View
    {
        abort_unless($this->isPlacedIn($generus, $this->visibleGroups($request->user())->pluck('id')->all()), 404);

        $records = ReadingRecord::where('generus_id', $generus->id)->orderBy('recorded_on')->orderBy('id')->get();

        return view('reading-records.print', [
            'generus' => $generus,
            'pages' => $records->isEmpty() ? collect([collect()]) : $records->chunk(30)->map->values()->values(),
        ]);
    }

    public function store(Request $request, Generus $generus): RedirectResponse
    {
        $this->authorizeManage($request->user(), $generus);

        ReadingRecord::create([...$this->validated($request, $generus), 'generus_id' => $generus->id]);

        return $this->backToStudent($request->user(), $generus, 'Kontrol bacaan berhasil ditambahkan.');
    }

    public function update(Request $request, ReadingRecord $readingRecord): RedirectResponse
    {
        $generus = $readingRecord->generus()->firstOrFail();
        $this->authorizeManage($request->user(), $generus);

        $readingRecord->update($this->validated($request, $generus, $readingRecord));

        return $this->backToStudent($request->user(), $generus, 'Kontrol bacaan berhasil diperbarui.');
    }

    public function destroy(Request $request, ReadingRecord $readingRecord): RedirectResponse
    {
        $generus = $readingRecord->generus()->firstOrFail();
        $this->authorizeManage($request->user(), $generus);

        $readingRecord->delete();

        return $this->backToStudent($request->user(), $generus, 'Kontrol bacaan berhasil dihapus.');
    }

    /**
     * Guru wajib dipilih dari guru aktif di kelompok murid; nama guru lama pada baris yang
     * diedit tetap diterima walau guru tersebut sudah tidak aktif.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, Generus $generus, ?ReadingRecord $record = null): array
    {
        return $request->validate([
            'recorded_on' => ['required', 'date', 'before_or_equal:today'],
            'material' => ['required', 'string', Rule::in($this->materialOptions($generus, [$record?->material])->flatten()->all())],
            'page_or_verse' => ['required', 'string', 'max:100'],
            'result' => ['required', Rule::in(array_keys(ReadingRecord::RESULTS))],
            'teacher_name' => ['required', 'string', Rule::in($this->teacherNamesFor($generus, $record)->all())],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * @return Collection<int, string>
     */
    private function teacherNamesFor(Generus $generus, ?ReadingRecord $record = null): Collection
    {
        $groupIds = $generus->assignments()->whereNull('ended_at')->whereNotNull('group_id')->pluck('group_id');

        return Teacher::whereIn('group_id', $groupIds)
            ->where('status', 'active')
            ->orderBy('name')
            ->pluck('name')
            ->when(filled($record?->teacher_name), fn (Collection $names) => $names->push($record->teacher_name))
            ->unique()
            ->values();
    }

    /**
     * @return Collection<int, Group>
     */
    private function visibleGroups(User $user): Collection
    {
        return Group::where('is_active', true)
            ->where(function (Builder $query) use ($user): void {
                $query->whereIn('id', Group::query()->manageableBy($user, Ujian::MANAGE_PERMISSION)->select('id'))
                    ->orWhereIn('id', Group::query()->manageableBy($user, self::VIEW_PERMISSION)->select('id'));
            })
            ->when($user->teacher?->group_id, fn (Builder $query, int $groupId) => $query->whereKey($groupId))
            ->with('village')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return list<int>
     */
    private function manageableGroupIds(User $user): array
    {
        if (! $user->hasPermission(Ujian::MANAGE_PERMISSION)) {
            return [];
        }

        return Group::where('is_active', true)
            ->manageableBy($user, Ujian::MANAGE_PERMISSION)
            ->pluck('id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }

    /**
     * @return Collection<int, Generus>
     */
    private function rosterFor(User $user, ?Group $group): Collection
    {
        if (! $group) {
            return collect();
        }

        return $this->rosterQuery($user, [$group->id])->with('learningClass')->orderBy('full_name')->get();
    }

    /**
     * @param  list<int>  $groupIds
     * @return Builder<Generus>
     */
    private function rosterQuery(User $user, array $groupIds): Builder
    {
        $taughtClassIds = $user->teacher?->classGrades()->pluck('class_grades.id') ?? collect();

        return Generus::where('status', 'active')
            ->inPlacement(['group_id' => $groupIds])
            ->when($taughtClassIds->isNotEmpty(), fn (Builder $query) => $query->whereIn('learning_class_id', $taughtClassIds));
    }

    /**
     * Semua murid dalam cakupan (urut nama A-Z) beserta catatan bacaan terakhirnya. Filter
     * jilid/surat, lancar/ulang, dan guru berlaku pada catatan terakhir tersebut.
     *
     * @param  list<int>  $groupIds
     * @param  list<int>  $visibleGroupIds
     * @return array{students: LengthAwarePaginator<int, Generus>, filters: array<string, array<int|string, string>>, stats: array<string, int>}
     */
    private function latestRecordsOverview(Request $request, User $user, array $groupIds, array $visibleGroupIds): array
    {
        $latestRecord = fn (string $column): Builder => ReadingRecord::select($column)
            ->whereColumn('reading_records.generus_id', 'generus.id')
            ->orderByDesc('recorded_on')
            ->orderByDesc('id')
            ->limit(1);

        $scopedStudentIds = $this->rosterQuery($user, $groupIds)->select('generus.id');
        $recordsInScope = ReadingRecord::whereIn('generus_id', $scopedStudentIds);

        $filters = [
            'kelas' => ClassGrade::whereIn('id', $this->rosterQuery($user, $groupIds)->select('learning_class_id'))
                ->orderBy('level_id')->orderBy('sort_order')->pluck('name', 'id')
                ->map(fn (string $name): string => "Kelas {$name}")->all(),
            'jilid' => (clone $recordsInScope)->distinct()->orderBy('material')->pluck('material', 'material')->all(),
            'hasil' => ReadingRecord::RESULTS,
            'guru' => (clone $recordsInScope)->distinct()->orderBy('teacher_name')->pluck('teacher_name', 'teacher_name')->all(),
        ];

        $today = now()->toDateString();
        $staleBefore = now()->subDays(self::STALE_AFTER_DAYS)->toDateString();
        $latestPerStudent = $this->rosterQuery($user, $groupIds)
            ->select('generus.id')
            ->selectSub($latestRecord('recorded_on'), 'latest_recorded_on')
            ->selectSub($latestRecord('result'), 'latest_result')
            ->toBase()
            ->get();

        $stats = [
            'total' => $latestPerStudent->count(),
            'today' => $latestPerStudent->filter(fn (object $row): bool => $row->latest_recorded_on !== null && substr($row->latest_recorded_on, 0, 10) === $today)->count(),
            'ulang' => $latestPerStudent->where('latest_result', 'ulang')->count(),
            'stale' => $latestPerStudent->filter(fn (object $row): bool => $row->latest_recorded_on !== null && substr($row->latest_recorded_on, 0, 10) < $staleBefore)->count(),
            'never' => $latestPerStudent->whereNull('latest_recorded_on')->count(),
        ];

        $students = $this->rosterQuery($user, $groupIds)
            ->select('generus.*')
            ->selectSub($latestRecord('id'), 'latest_reading_record_id')
            ->when($request->filled('q'), fn (Builder $query) => $query->where('full_name', 'like', '%'.$request->string('q')->trim().'%'))
            ->when($request->filled('kelas'), fn (Builder $query) => $query->where('learning_class_id', $request->integer('kelas')))
            ->when($request->filled('jilid'), fn (Builder $query) => $query->where($latestRecord('material'), $request->string('jilid')->value()))
            ->when($request->filled('hasil'), fn (Builder $query) => $query->where($latestRecord('result'), $request->string('hasil')->value()))
            ->when($request->filled('guru'), fn (Builder $query) => $query->where($latestRecord('teacher_name'), $request->string('guru')->value()))
            ->when($request->string('status')->value() === 'hari-ini', fn (Builder $query) => $query->where($latestRecord('recorded_on'), '>=', $today))
            ->when($request->string('status')->value() === 'lama', fn (Builder $query) => $query->where($latestRecord('recorded_on'), '<', $staleBefore))
            ->when($request->string('status')->value() === 'belum', fn (Builder $query) => $query->whereNotIn('generus.id', ReadingRecord::select('generus_id')))
            ->with([
                'learningClass',
                'assignments' => fn ($query) => $query->whereNull('ended_at')->whereIn('group_id', $visibleGroupIds)->with('group'),
            ])
            ->orderBy('full_name')
            ->paginate(30)
            ->withQueryString();

        $records = ReadingRecord::whereIn('id', $students->pluck('latest_reading_record_id')->filter())->get()->keyBy('id');
        $students->each(fn (Generus $student) => $student->setRelation('latestReadingRecord', $records->get($student->latest_reading_record_id)));

        return ['students' => $students, 'filters' => $filters, 'stats' => $stats];
    }

    /**
     * Materi bacaan RPP (Jenis = bacaan, atau berada di kategori bacaan) untuk kelas KBM murid
     * dan satu kelas di atasnya, dikelompokkan per kelas, ditambah materi lama di baris yang
     * sedang diedit. Murid tanpa kelas KBM mendapat materi bacaan semua kelas.
     *
     * @param  list<string|null>  $extraTitles
     * @return Collection<string, list<string>>
     */
    private function materialOptions(Generus $generus, array $extraTitles = []): Collection
    {
        $classGradeIds = $this->readingClassGradeIds($generus);
        $seen = [];
        $options = LearningMaterial::where('is_active', true)
            ->when($classGradeIds !== [], fn (Builder $query) => $query->whereHas('materialChapter.materialCategory', fn (Builder $category) => $category->whereIn('class_grade_id', $classGradeIds)))
            ->whereHas('materialChapter', fn (Builder $chapter) => $chapter->where('is_active', true))
            ->where(fn (Builder $query) => $query
                ->where('jenis', 'bacaan')
                ->orWhereHas('materialChapter.materialCategory', fn (Builder $category) => $category->where('is_active', true)->whereIn('code', self::MATERIAL_CODES)))
            ->with('materialChapter.materialCategory.classGrade')
            ->get()
            ->sortBy(fn (LearningMaterial $material): array => [
                $material->materialChapter->materialCategory->classGrade?->level_id ?? PHP_INT_MAX,
                $material->materialChapter->materialCategory->classGrade?->sort_order ?? PHP_INT_MAX,
                $material->materialChapter->materialCategory->semester_id,
                $material->materialChapter->sort_order,
                $material->sort_order,
            ])
            ->groupBy(fn (LearningMaterial $material): string => 'Kelas '.($material->materialChapter->materialCategory->classGrade?->name ?? '-'))
            ->map(function (Collection $materials) use (&$seen): array {
                $titles = $materials->pluck('title')->reject(fn (string $title): bool => isset($seen[$title]))->unique()->values()->all();
                $seen += array_fill_keys($titles, true);

                return $titles;
            })
            ->filter();

        $extras = collect($extraTitles)->filter()->reject(fn (string $title): bool => isset($seen[$title]))->unique()->values()->all();

        return $extras === [] ? $options : $options->put('Lainnya', $extras);
    }

    /**
     * Kelas KBM murid dan kelas berikutnya dalam urutan kenaikan kelas.
     *
     * @return list<int>
     */
    private function readingClassGradeIds(Generus $generus): array
    {
        $classGrade = $generus->learningClass;

        if (! $classGrade) {
            return [];
        }

        return array_values(array_filter([$classGrade->id, GradePromotionService::nextClassGradeFor($classGrade)?->id]));
    }

    /**
     * Materi terakhir murid bila masih ada di pilihan; jika tidak, materi pertama di kelasnya sendiri.
     *
     * @param  Collection<string, list<string>>  $materials
     */
    private function defaultMaterial(?Generus $generus, Collection $materials, ?string $lastMaterial): ?string
    {
        if ($lastMaterial !== null && in_array($lastMaterial, $materials->flatten()->all(), true)) {
            return $lastMaterial;
        }

        $ownClass = $generus?->learningClass ? 'Kelas '.$generus->learningClass->name : null;

        return $materials->get($ownClass)[0] ?? null;
    }

    /**
     * @param  list<int>  $groupIds
     */
    private function isPlacedIn(Generus $generus, array $groupIds): bool
    {
        return Generus::whereKey($generus->id)->inPlacement(['group_id' => $groupIds])->exists();
    }

    private function authorizeManage(User $user, Generus $generus): void
    {
        abort_unless($this->isPlacedIn($generus, $this->manageableGroupIds($user)), 404);
    }

    private function backToStudent(User $user, Generus $generus, string $message): RedirectResponse
    {
        $groupId = $generus->assignments()
            ->whereNull('ended_at')
            ->whereIn('group_id', $this->manageableGroupIds($user))
            ->value('group_id');

        return redirect()
            ->route('reading-records.index', ['group_id' => $groupId, 'generus_id' => $generus->id])
            ->with('success', $message);
    }
}
