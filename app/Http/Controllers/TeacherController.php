<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\ClassGrade;
use App\Models\Generus;
use App\Models\Group;
use App\Models\Region;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Village;
use App\Support\FaceDescriptors;
use App\Support\ListView;
use App\Support\PhotoThumbnail;
use App\Support\Sheets\TeacherSheet;
use chillerlan\QRCode\QRCode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class TeacherController extends Controller
{
    use HandlesSheets;

    private const MANAGE_PERMISSION = 'manage-teachers';

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $teachers = Teacher::visibleTo($request->user())
            ->with(['village', 'group', 'classGrades'])
            ->withCount('students')
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('registration_number', 'like', $like));
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('teachers.index', [
            'teachers' => $teachers,
            'listView' => ListView::resolve($request, 'teachers'),
            'classGrades' => ClassGrade::where('is_active', true)->orderBy('sort_order')->get(),
            ...$this->placementOptions($request->user()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTeacher($request);
        $photoPath = $this->storePhoto($validated['photo'] ?? null);

        $teacher = retry(3, fn () => Teacher::create([
            ...Arr::except($validated, ['photo', 'face_descriptor', 'class_grade_ids']),
            'registration_number' => Teacher::nextRegistrationNumber(),
            'photo' => $photoPath,
            'face_descriptor' => $photoPath !== null ? FaceDescriptors::parse($validated['face_descriptor'] ?? null) : null,
        ]), when: fn (Throwable $exception): bool => $exception instanceof UniqueConstraintViolationException);

        $teacher->classGrades()->sync($validated['class_grade_ids'] ?? []);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->exportSheet(new TeacherSheet($request->user()));
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new TeacherSheet($request->user()));
    }

    public function show(Request $request, Teacher $teacher): View
    {
        $this->ensureVisible($request, $teacher);

        $teacher->load([
            'region',
            'village',
            'group',
            'classGrades',
            'students' => fn ($query) => $query->with('learningClass')->orderBy('full_name'),
            'learningSessions' => fn ($query) => $query->with('material')->latest('session_date')->limit(5),
        ]);

        return view('teachers.show', ['teacher' => $teacher]);
    }

    public function photo(Request $request, Teacher $teacher): StreamedResponse
    {
        $this->ensureVisible($request, $teacher);

        return PhotoThumbnail::response((string) $teacher->photo, $request->query('size'));
    }

    public function edit(Request $request, Teacher $teacher): View
    {
        $this->ensureManageable($request, $teacher);

        return view('teachers.edit', [
            'teacher' => $teacher->load('classGrades'),
            'classGrades' => ClassGrade::where('is_active', true)->orderBy('sort_order')->get(),
            ...$this->placementOptions($request->user()),
        ]);
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $this->ensureManageable($request, $teacher);

        $validated = $this->validateTeacher($request, $teacher);
        $oldPhotoPath = $teacher->photo;
        $newPhotoPath = $this->storePhoto($validated['photo'] ?? null);

        $teacher->update([
            ...Arr::except($validated, ['photo', 'face_descriptor', 'class_grade_ids']),
            ...($newPhotoPath !== null ? ['photo' => $newPhotoPath, 'face_descriptor' => FaceDescriptors::parse($validated['face_descriptor'] ?? null)] : []),
        ]);

        $teacher->classGrades()->sync($validated['class_grade_ids'] ?? []);

        if ($newPhotoPath !== null && $oldPhotoPath !== null) {
            Storage::delete($oldPhotoPath);
        }

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Request $request, Teacher $teacher): RedirectResponse
    {
        $this->ensureManageable($request, $teacher);

        if ($teacher->hasActivityHistory()) {
            return back()->withErrors([
                'teacher' => 'Guru ini masih tercatat di sesi KBM, evaluasi, tindak lanjut, atau penugasan sehingga tidak dapat dihapus. Ubah statusnya menjadi Nonaktif.',
            ]);
        }

        $teacher->delete();

        if ($teacher->photo !== null) {
            Storage::delete($teacher->photo);
        }

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }

    public function idCard(Request $request, Teacher $teacher): View
    {
        $this->ensureVisible($request, $teacher);

        return view('id-cards.show', [
            'cardTitle' => 'Kartu Identitas Guru',
            'name' => $teacher->name,
            'registrationNumber' => $teacher->registration_number,
            'photoDataUri' => $teacher->photoDataUri(),
            'qrCode' => (new QRCode)->render($teacher->registration_number),
            'backUrl' => route('teachers.edit', $teacher),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTeacher(Request $request, ?Teacher $teacher = null): array
    {
        $user = $request->user();
        $request->merge([
            ...$this->lockedPlacement($user),
            'region_id' => Region::karawangTimur()->id,
            'rfid_uid' => Generus::normalizeRfidUid($request->input('rfid_uid')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('teachers', 'email')->ignore($teacher?->id)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'face_descriptor' => ['nullable', FaceDescriptors::rule()],
            'rfid_uid' => ['nullable', 'string', 'max:50', Rule::unique('teachers', 'rfid_uid')->ignore($teacher?->id)],
            'region_id' => ['required', Rule::exists('regions', 'id')->where('is_active', true)],
            'village_id' => [
                'required',
                Rule::exists('villages', 'id')->where('region_id', $request->input('region_id'))->where('is_active', true),
            ],
            'group_id' => [
                'required',
                Rule::exists('groups', 'id')->where('village_id', $request->input('village_id'))->where('is_active', true),
            ],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'class_grade_ids' => ['nullable', 'array'],
            'class_grade_ids.*' => ['integer', Rule::exists('class_grades', 'id')->where('is_active', true)],
        ]);

        if (! $user->coversPlacement(self::MANAGE_PERMISSION, (int) $validated['region_id'], (int) $validated['village_id'], (int) $validated['group_id'])) {
            throw ValidationException::withMessages([
                'group_id' => 'Kelompok yang dipilih berada di luar wilayah akses Anda.',
            ]);
        }

        return $validated;
    }

    /**
     * Placement values a scoped user cannot change: a group role fixes village and group;
     * a village role fixes the village.
     *
     * @return array<string, int>
     */
    private function lockedPlacement(?User $user): array
    {
        if ($user === null || $user->hasGlobalAccess(self::MANAGE_PERMISSION)) {
            return [];
        }

        $ids = $user->scopedPlacementIds(self::MANAGE_PERMISSION);

        if (count($ids['group_id'] ?? []) === 1 && ! isset($ids['village_id']) && ! isset($ids['region_id'])) {
            $group = Group::find($ids['group_id'][0]);

            return $group === null ? [] : [
                'village_id' => $group->village_id,
                'group_id' => $group->id,
            ];
        }

        if (count($ids['village_id'] ?? []) === 1 && ! isset($ids['region_id'])) {
            $village = Village::find($ids['village_id'][0]);

            return $village === null ? [] : ['village_id' => $village->id];
        }

        return [];
    }

    /**
     * @return array<string, mixed>
     */
    private function placementOptions(?User $user): array
    {
        if ($user === null) {
            return ['villages' => collect(), 'groups' => collect(), 'lockedPlacement' => []];
        }

        $isGlobal = $user->hasGlobalAccess(self::MANAGE_PERMISSION);
        $ids = $user->scopedPlacementIds(self::MANAGE_PERMISSION);

        $groups = Group::where('is_active', true)
            ->when(! $isGlobal, function (Builder $query) use ($ids): void {
                if ($ids === []) {
                    $query->whereRaw('1 = 0');

                    return;
                }

                $query->where(function (Builder $scoped) use ($ids): void {
                    if (isset($ids['group_id'])) {
                        $scoped->orWhereIn('id', $ids['group_id']);
                    }

                    if (isset($ids['village_id'])) {
                        $scoped->orWhereIn('village_id', $ids['village_id']);
                    }

                    if (isset($ids['region_id'])) {
                        $scoped->orWhereHas('village', fn (Builder $village) => $village->whereIn('region_id', $ids['region_id']));
                    }
                });
            })
            ->orderBy('name')
            ->get();
        $villages = Village::where('is_active', true)
            ->when(! $isGlobal, fn (Builder $query) => $query->whereIn('id', $groups->pluck('village_id')))
            ->orderBy('name')
            ->get();

        return [
            'villages' => $villages,
            'groups' => $groups,
            'lockedPlacement' => $this->lockedPlacement($user),
        ];
    }

    private function ensureVisible(Request $request, Teacher $teacher): void
    {
        abort_unless(Teacher::visibleTo($request->user())->whereKey($teacher->id)->exists(), 404);
    }

    /**
     * Narrower than ensureVisible(): a kelompok executor's view-teachers permission widens to
     * their whole desa (see User::scopedPlacementIdsAny()), but editing or deleting a teacher
     * must stay within their manage-teachers scope alone.
     */
    private function ensureManageable(Request $request, Teacher $teacher): void
    {
        $covered = $request->user()?->coversPlacement(self::MANAGE_PERMISSION, $teacher->region_id, $teacher->village_id, $teacher->group_id) ?? false;

        abort_unless($covered, 404);
    }

    private function storePhoto(?UploadedFile $photo): ?string
    {
        return $photo?->store(Teacher::PHOTO_DIRECTORY);
    }
}
