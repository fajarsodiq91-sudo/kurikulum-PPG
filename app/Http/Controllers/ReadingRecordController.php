<?php

namespace App\Http\Controllers;

use App\Models\Generus;
use App\Models\Group;
use App\Models\LearningMaterial;
use App\Models\ReadingRecord;
use App\Models\Teacher;
use App\Models\Ujian;
use App\Models\User;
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

        return view('reading-records.index', [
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
            'materials' => $generus && $canManage ? $this->materialOptions([$editing?->material, $lastMaterial]) : collect(),
            'lastMaterial' => $lastMaterial,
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
            'material' => ['required', 'string', Rule::in($this->materialOptions([
                $record?->material,
                ReadingRecord::where('generus_id', $generus->id)->latest('recorded_on')->latest('id')->value('material'),
            ])->flatten()->all())],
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

        $taughtClassIds = $user->teacher?->classGrades()->pluck('class_grades.id') ?? collect();

        return Generus::where('status', 'active')
            ->inPlacement(['group_id' => [$group->id]])
            ->when($taughtClassIds->isNotEmpty(), fn (Builder $query) => $query->whereIn('learning_class_id', $taughtClassIds))
            ->with('learningClass')
            ->orderBy('full_name')
            ->get();
    }

    /**
     * Seluruh materi bacaan RPP dari semua kelas, dikelompokkan per kelas, ditambah materi lain
     * yang perlu tetap bisa dipilih (materi lama di baris yang diedit / catatan terakhir murid).
     *
     * @param  list<string|null>  $extraTitles
     * @return Collection<string, list<string>>
     */
    private function materialOptions(array $extraTitles = []): Collection
    {
        $seen = [];
        $options = LearningMaterial::where('is_active', true)
            ->whereHas('materialChapter', fn (Builder $chapter) => $chapter
                ->where('is_active', true)
                ->whereHas('materialCategory', fn (Builder $category) => $category->where('is_active', true)->whereIn('code', self::MATERIAL_CODES)))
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
