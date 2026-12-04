<?php

namespace App\Http\Controllers;

use App\Exports\GenerusExport;
use App\Imports\GenerusImport;
use App\Models\ClassGrade;
use App\Models\Generus;
use App\Models\GenerusAssignment;
use App\Models\Group;
use App\Models\Guardian;
use App\Models\Level;
use App\Models\Region;
use App\Models\User;
use App\Models\Village;
use App\Support\FaceDescriptors;
use App\Support\ListView;
use chillerlan\QRCode\QRCode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class GenerusController extends Controller
{
    /**
     * Biodata fields an edit may change; registration, record number and NIS stay fixed.
     *
     * @var list<string>
     */
    private const EDITABLE_FIELDS = [
        'full_name',
        'school_name',
        'father_name',
        'mother_name',
        'father_occupation',
        'mother_occupation',
        'phone_number',
        'gender',
        'birth_place',
        'birth_date',
        'birth_order',
        'sibling_count',
        'school_grade_id',
        'learning_class_id',
        'status',
        'notes',
    ];

    /**
     * @var list<string>
     */
    private const PLACEMENT_FIELDS = ['region_id', 'village_id', 'group_id', 'level_id'];

    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');
        $mineOnly = $user?->teacher_id !== null && $request->boolean('mine');

        $generus = Generus::visibleTo($user)
            ->with([
                'assignments' => fn ($query) => $query->whereNull('ended_at'),
                'assignments.region',
                'assignments.village',
                'assignments.group',
                'assignments.level',
                'learningClass',
            ])
            ->withCount([
                'sessionAttendances as attendances_this_month_count' => fn (Builder $query) => $query->whereHas('learningSession', fn (Builder $session) => $session->whereBetween('session_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])),
                'sessionAttendances as present_this_month_count' => fn (Builder $query) => $query->whereIn('status', ['present', 'late'])->whereHas('learningSession', fn (Builder $session) => $session->whereBetween('session_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])),
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(fn ($query) => $query->where('full_name', 'like', $like)->orWhere('registration_number', 'like', $like));
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($mineOnly, fn ($query) => $query->whereHas('teachers', fn (Builder $teachers) => $teachers->whereKey($user->teacher_id)))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('generus.index', [
            'generus' => $generus,
            'canFilterMine' => $user?->teacher_id !== null,
            'listView' => ListView::resolve($request, 'generus'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGenerus($request);

        $this->ensurePlacementIsWithinUserScope($request->user(), $validated);

        $photoPath = $this->storePhoto($validated['photo'] ?? null);

        retry(3, fn () => DB::transaction(function () use ($validated, $photoPath): void {
            $registrationNumber = $this->generateRegistrationNumber();
            $recordNumber = $this->generateRecordNumber();

            $generus = Generus::create([
                'registration_number' => $registrationNumber,
                'record_number' => $recordNumber,
                'full_name' => $validated['full_name'],
                'nis' => $registrationNumber,
                'school_name' => $validated['school_name'] ?? null,
                'father_name' => $validated['father_name'] ?? null,
                'mother_name' => $validated['mother_name'] ?? null,
                'father_occupation' => $validated['father_occupation'] ?? null,
                'mother_occupation' => $validated['mother_occupation'] ?? null,
                'phone_number' => $validated['phone_number'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'birth_order' => $validated['birth_order'] ?? null,
                'sibling_count' => $validated['sibling_count'] ?? null,
                'school_grade_id' => $validated['school_grade_id'] ?? null,
                'learning_class_id' => $validated['learning_class_id'] ?? null,
                'photo' => $photoPath,
                'rfid_uid' => $validated['rfid_uid'] ?? null,
                'face_descriptor' => $photoPath !== null ? FaceDescriptors::parse($validated['face_descriptor'] ?? null) : null,
                'status' => $validated['status'],
                'transfer_destination' => $validated['transfer_destination'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            GenerusAssignment::create([
                'generus_id' => $generus->id,
                'region_id' => $validated['region_id'] ?? null,
                'village_id' => $validated['village_id'] ?? null,
                'group_id' => $validated['group_id'] ?? null,
                'level_id' => $validated['level_id'] ?? null,
                'assigned_at' => now()->toDateString(),
                'notes' => ($validated['transfer_destination'] ?? null) === 'external'
                    ? 'Pindah sambung ke luar daerah.'
                    : ($validated['notes'] ?? null),
            ]);
        }), when: fn (Throwable $exception): bool => $exception instanceof UniqueConstraintViolationException);

        return redirect()->route('generus.index')->with('success', 'Generus berhasil ditambahkan.');
    }

    public function create(Request $request): View
    {
        return view('generus.create', [
            'generatedRegistrationNumber' => $this->generateRegistrationNumber(),
            'generatedRecordNumber' => $this->generateRecordNumber(),
            ...$this->placementOptions($request->user()),
            'originVillages' => Village::where('is_active', true)->orderBy('name')->get(),
            'originGroups' => Group::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Names of parents already on record, for the father/mother inputs to suggest so the same
     * parent is not typed differently for each child.
     */
    public function parentSuggestions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'relationship' => ['required', Rule::in(['Ayah', 'Ibu'])],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $guardians = Guardian::query()
            ->where('relationship', $validated['relationship'])
            ->when(filled($validated['q'] ?? null), fn (Builder $query) => $query->where('full_name', 'like', '%'.addcslashes($validated['q'], '%_\\').'%'))
            ->with('generus:id,full_name')
            ->orderBy('full_name')
            ->limit(10)
            ->get();

        return response()->json([
            'data' => $guardians->map(fn (Guardian $guardian): array => [
                'name' => $guardian->full_name,
                'children' => $guardian->generus->pluck('full_name')->take(3)->implode(', '),
            ])->values(),
        ]);
    }

    /**
     * Generus recorded as pindah sambung (internal) who left their origin group and have no
     * placement yet, matched by the group they left. Used by the "Tambah Generus" intake
     * flow to look up who to receive without retyping their biodata.
     */
    public function pendingTransfers(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'group_id' => ['required', 'integer', Rule::exists('groups', 'id')],
        ]);

        $candidates = $this->pendingTransferCandidates((int) $validated['group_id']);

        return response()->json([
            'data' => $candidates->map(fn (Generus $generus): array => [
                'id' => $generus->id,
                'registration_number' => $generus->registration_number,
                'nis' => $generus->nis,
                'full_name' => $generus->full_name,
                'school_name' => $generus->school_name,
                'father_name' => $generus->father_name,
                'mother_name' => $generus->mother_name,
                'father_occupation' => $generus->father_occupation,
                'mother_occupation' => $generus->mother_occupation,
                'phone_number' => $generus->phone_number,
                'gender' => $generus->gender,
                'birth_place' => $generus->birth_place,
                'birth_date' => $generus->birth_date?->format('Y-m-d'),
                'birth_order' => $generus->birth_order,
                'sibling_count' => $generus->sibling_count,
                'school_grade_id' => $generus->school_grade_id,
                'learning_class_id' => $generus->learning_class_id,
                'notes' => $generus->notes,
            ])->values(),
        ]);
    }

    /**
     * Completes an internal pindah sambung: the existing generus keeps their identity
     * (registration number and NIS) but gets a fresh placement at the receiving group, and
     * their status returns to active.
     */
    public function receiveTransfer(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $this->validateReceiveTransfer($request);

        $generus = Generus::query()->whereKey($validated['generus_id'])->firstOrFail();

        if ($generus->status !== 'pindah_sambung'
            || $generus->transfer_destination !== 'internal'
            || $this->currentAssignment($generus) !== null) {
            throw ValidationException::withMessages([
                'generus_id' => 'Generus ini sudah tidak berstatus menunggu pindah sambung.',
            ]);
        }

        $this->ensurePlacementIsWithinUserScope($user, $validated);

        DB::transaction(function () use ($generus, $validated): void {
            $generus->update([
                ...collect(self::EDITABLE_FIELDS)
                    ->reject(fn (string $field): bool => $field === 'status')
                    ->mapWithKeys(fn (string $field): array => [$field => $validated[$field] ?? null])
                    ->all(),
                'status' => 'active',
                'transfer_destination' => null,
            ]);

            $this->syncPlacement($generus, $validated);
        });

        return redirect()->route('generus.show', $generus)->with('success', 'Generus berhasil diterima dari pindah sambung.');
    }

    public function photo(Request $request, Generus $generus): StreamedResponse
    {
        $this->ensureGenerusIsVisible($request->user(), $generus);
        abort_if(blank($generus->photo) || ! Storage::exists($generus->photo), 404);

        return Storage::response($generus->photo, null, ['Cache-Control' => 'private, max-age=86400']);
    }

    public function show(Request $request, Generus $generus): View
    {
        $this->ensureGenerusIsVisible($request->user(), $generus);

        $generus->load([
            'schoolGrade',
            'learningClass',
            'assignments' => fn ($query) => $query->latest('assigned_at')->latest('id'),
            'assignments.region',
            'assignments.village',
            'assignments.group',
            'assignments.level',
        ]);

        return view('generus.show', ['generus' => $generus]);
    }

    public function idCard(Request $request, Generus $generus): View
    {
        $this->ensureGenerusIsVisible($request->user(), $generus);

        return view('id-cards.show', [
            'cardTitle' => 'Kartu Identitas Generus',
            'name' => $generus->full_name,
            'registrationNumber' => $generus->registration_number,
            'photoDataUri' => $generus->photoDataUri(),
            'qrCode' => (new QRCode)->render($generus->registration_number),
            'backUrl' => route('generus.show', $generus),
        ]);
    }

    public function edit(Request $request, Generus $generus): View
    {
        $this->ensureGenerusIsManageable($request->user(), $generus);

        return view('generus.edit', [
            'generus' => $generus,
            'currentAssignment' => $this->currentAssignment($generus),
            ...$this->placementOptions($request->user()),
        ]);
    }

    public function update(Request $request, Generus $generus): RedirectResponse
    {
        $user = $request->user();
        $this->ensureGenerusIsManageable($user, $generus);

        $validated = $this->validateGenerus($request);
        $this->ensurePlacementIsWithinUserScope($user, $validated);

        $oldPhotoPath = $generus->photo;
        $newPhotoPath = $this->storePhoto($validated['photo'] ?? null);

        // Kelas KBM only changes through a munaqosah decision (see GradePromotionService) once
        // a generus already has one; a super admin may still correct a data-entry mistake.
        $editableFields = ($generus->learning_class_id !== null && ! $user->isSuperAdmin())
            ? collect(self::EDITABLE_FIELDS)->reject(fn (string $field): bool => $field === 'learning_class_id')
            : collect(self::EDITABLE_FIELDS);

        DB::transaction(function () use ($generus, $validated, $newPhotoPath, $editableFields): void {
            $generus->update([
                ...$editableFields->mapWithKeys(fn (string $field): array => [$field => $validated[$field] ?? null])->all(),
                'transfer_destination' => $validated['transfer_destination'] ?? null,
                'rfid_uid' => $validated['rfid_uid'] ?? null,
                ...($newPhotoPath !== null ? ['photo' => $newPhotoPath, 'face_descriptor' => FaceDescriptors::parse($validated['face_descriptor'] ?? null)] : []),
            ]);

            $this->syncPlacement($generus, $validated);
        });

        if ($newPhotoPath !== null && $oldPhotoPath !== null) {
            Storage::delete($oldPhotoPath);
        }

        return redirect()->route('generus.show', $generus)->with('success', 'Data generus berhasil diperbarui.');
    }

    public function destroy(Request $request, Generus $generus): RedirectResponse
    {
        $this->ensureGenerusIsManageable($request->user(), $generus);

        $generus->delete();

        return redirect()->route('generus.index')->with('success', "Generus {$generus->full_name} berhasil dihapus.");
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:10240'],
        ]);

        @set_time_limit(300);

        DB::transaction(function () use ($request, $validated): void {
            $import = new GenerusImport($request->user());

            Excel::import($import, $validated['file']);

            if ($import->errors() !== []) {
                throw ValidationException::withMessages($import->errors());
            }
        });

        return redirect()->route('generus.index')->with('success', 'Data generus berhasil diimpor dari XLSX.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        return Excel::download(new GenerusExport($request->user()), 'generus.xlsx');
    }

    /**
     * @param  array<string, mixed>  $validated
     *
     * @throws ValidationException
     */
    private function ensurePlacementIsWithinUserScope(User $user, array $validated): void
    {
        if ($user->hasGlobalAccess(Generus::MANAGE_PERMISSION)) {
            return;
        }

        if (($validated['transfer_destination'] ?? null) === 'external') {
            throw ValidationException::withMessages([
                'transfer_destination' => 'Hanya admin dengan akses global yang dapat mencatat pindah sambung ke luar daerah.',
            ]);
        }

        if (($validated['transfer_destination'] ?? null) === 'internal' && ($validated['group_id'] ?? null) === null) {
            return;
        }

        $isCovered = $user->coversPlacement(
            Generus::MANAGE_PERMISSION,
            (int) $validated['region_id'],
            (int) $validated['village_id'],
            (int) $validated['group_id'],
        );

        if (! $isCovered) {
            throw ValidationException::withMessages([
                'group_id' => 'Kelompok yang dipilih berada di luar wilayah akses Anda.',
            ]);
        }
    }

    /**
     * @param  Builder<Group>  $query
     */
    private function limitGroupsToScope(Builder $query, User $user): void
    {
        $placementIds = $user->scopedPlacementIds(Generus::MANAGE_PERMISSION);

        if ($placementIds === []) {
            $query->whereRaw('1 = 0');

            return;
        }

        $query->where(function (Builder $scoped) use ($placementIds): void {
            if (isset($placementIds['group_id'])) {
                $scoped->orWhereIn('id', $placementIds['group_id']);
            }

            if (isset($placementIds['village_id'])) {
                $scoped->orWhereIn('village_id', $placementIds['village_id']);
            }

            if (isset($placementIds['region_id'])) {
                $scoped->orWhereHas('village', fn (Builder $village) => $village->whereIn('region_id', $placementIds['region_id']));
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGenerus(Request $request): array
    {
        if ($request->input('status') !== 'pindah_sambung') {
            $request->merge(['transfer_destination' => null]);
        }

        $request->merge(['rfid_uid' => Generus::normalizeRfidUid($request->input('rfid_uid'))]);

        if ($request->input('status') !== 'pindah_sambung' || filled($request->input('village_id'))) {
            $request->merge(['region_id' => Region::karawangTimur()->id]);
        }

        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'nis' => ['nullable', 'string', 'max:50'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'father_occupation' => ['nullable', 'string', 'max:255'],
            'mother_occupation' => ['nullable', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'string', 'max:50'],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'birth_order' => ['nullable', 'integer', 'min:1', 'max:32767'],
            'sibling_count' => ['nullable', 'integer', 'min:0', 'max:32767'],
            'school_grade_id' => ['nullable', Rule::exists('class_grades', 'id')->where('is_active', true)],
            'learning_class_id' => ['nullable', Rule::exists('class_grades', 'id')->where('is_active', true)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'rfid_uid' => ['nullable', 'string', 'max:50', Rule::unique('generus', 'rfid_uid')->ignore($request->route('generus'))],
            'face_descriptor' => ['nullable', FaceDescriptors::rule()],
            'status' => ['required', Rule::in(['active', 'pindah_sambung', 'married'])],
            'transfer_destination' => [
                Rule::requiredIf(fn (): bool => $request->input('status') === 'pindah_sambung'),
                'nullable',
                Rule::in(['internal', 'external']),
            ],
            'region_id' => [
                Rule::requiredIf(fn (): bool => $request->input('status') !== 'pindah_sambung'),
                'nullable',
                Rule::exists('regions', 'id')->where('is_active', true),
            ],
            'village_id' => [
                Rule::requiredIf(fn (): bool => $request->input('status') !== 'pindah_sambung'),
                'nullable',
                Rule::exists('villages', 'id')
                    ->where('region_id', $request->input('region_id'))
                    ->where('is_active', true),
            ],
            'group_id' => [
                Rule::requiredIf(fn (): bool => $request->input('status') !== 'pindah_sambung'),
                'nullable',
                Rule::exists('groups', 'id')
                    ->where('village_id', $request->input('village_id'))
                    ->where('is_active', true),
            ],
            'level_id' => [
                Rule::requiredIf(fn (): bool => $request->input('status') !== 'pindah_sambung'),
                'nullable',
                Rule::exists('levels', 'id')->where('is_active', true),
            ],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function storePhoto(?UploadedFile $photo): ?string
    {
        return $photo?->store(Generus::PHOTO_DIRECTORY);
    }

    /**
     * Ends the current placement and records a new one when the placement changed;
     * otherwise only the current placement's status is updated. A pindah sambung marked
     * without a known destination group simply ends the current placement, leaving the
     * generus pending until another group receives them.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncPlacement(Generus $generus, array $validated): void
    {
        $isExternal = ($validated['transfer_destination'] ?? null) === 'external';
        $currentAssignment = $this->currentAssignment($generus);

        if (! $isExternal && ($validated['group_id'] ?? null) === null) {
            $currentAssignment?->update([
                'ended_at' => now()->toDateString(),
            ]);

            return;
        }

        $placement = collect(self::PLACEMENT_FIELDS)
            ->mapWithKeys(fn (string $field): array => [
                $field => $isExternal || $validated[$field] === null ? null : (int) $validated[$field],
            ])
            ->all();

        $isSamePlacement = $currentAssignment !== null && collect($placement)
            ->every(fn (?int $id, string $field): bool => ($currentAssignment->{$field} === null ? null : (int) $currentAssignment->{$field}) === $id);

        if ($isSamePlacement) {
            return;
        }

        $currentAssignment?->update([
            'ended_at' => now()->toDateString(),
        ]);

        $generus->assignments()->create([
            ...$placement,
            'assigned_at' => now()->toDateString(),
            'notes' => $isExternal ? 'Pindah sambung ke luar daerah.' : null,
        ]);
    }

    private function currentAssignment(Generus $generus): ?GenerusAssignment
    {
        return $generus->assignments()
            ->whereNull('ended_at')
            ->latest('assigned_at')
            ->latest('id')
            ->first();
    }

    /**
     * Generus marked pindah sambung (internal) whose most recent assignment ended at the
     * given group and who have not been placed anywhere since.
     *
     * @return EloquentCollection<int, Generus>
     */
    private function pendingTransferCandidates(int $groupId): EloquentCollection
    {
        return Generus::query()
            ->where('status', 'pindah_sambung')
            ->where('transfer_destination', 'internal')
            ->with(['assignments' => fn ($query) => $query->latest('assigned_at')->latest('id')])
            ->get()
            ->filter(function (Generus $generus) use ($groupId): bool {
                $latest = $generus->assignments->first();

                return $latest !== null && $latest->ended_at !== null && (int) $latest->group_id === $groupId;
            })
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function validateReceiveTransfer(Request $request): array
    {
        $request->merge(['region_id' => Region::karawangTimur()->id]);

        return $request->validate([
            'generus_id' => ['required', 'integer', Rule::exists('generus', 'id')],
            'full_name' => ['required', 'string', 'max:255'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'father_occupation' => ['nullable', 'string', 'max:255'],
            'mother_occupation' => ['nullable', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'string', 'max:50'],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'birth_order' => ['nullable', 'integer', 'min:1', 'max:32767'],
            'sibling_count' => ['nullable', 'integer', 'min:0', 'max:32767'],
            'school_grade_id' => ['nullable', Rule::exists('class_grades', 'id')->where('is_active', true)],
            'learning_class_id' => ['nullable', Rule::exists('class_grades', 'id')->where('is_active', true)],
            'region_id' => ['required', Rule::exists('regions', 'id')->where('is_active', true)],
            'village_id' => [
                'required',
                Rule::exists('villages', 'id')
                    ->where('region_id', $request->input('region_id'))
                    ->where('is_active', true),
            ],
            'group_id' => [
                'required',
                Rule::exists('groups', 'id')
                    ->where('village_id', $request->input('village_id'))
                    ->where('is_active', true),
            ],
            'level_id' => ['required', Rule::exists('levels', 'id')->where('is_active', true)],
            'notes' => ['nullable', 'string'],
        ]);
    }

    /**
     * Placement dropdown options limited to the user's scope.
     *
     * @return array<string, mixed>
     */
    private function placementOptions(User $user): array
    {
        $isGlobal = $user->hasGlobalAccess(Generus::MANAGE_PERMISSION);

        $groups = Group::where('is_active', true)
            ->when(! $isGlobal, fn (Builder $query) => $this->limitGroupsToScope($query, $user))
            ->get();
        $villages = Village::where('is_active', true)
            ->when(! $isGlobal, fn (Builder $query) => $query->whereIn('id', $groups->pluck('village_id')))
            ->get();

        return [
            'villages' => $villages,
            'groups' => $groups,
            'levels' => Level::where('is_active', true)->orderBy('sort_order')->get(),
            'classGrades' => ClassGrade::where('is_active', true)->orderBy('sort_order')->get(),
        ];
    }

    /**
     * Out-of-scope generus respond with 404 so their existence is not revealed.
     */
    private function ensureGenerusIsVisible(?User $user, Generus $generus): void
    {
        abort_unless(Generus::visibleTo($user)->whereKey($generus->id)->exists(), 404);
    }

    /**
     * Narrower than ensureGenerusIsVisible(): a kelompok executor's view-generus permission
     * widens to their whole desa (see User::scopedPlacementIdsAny()), but editing or deleting a
     * generus must stay within their manage-generus scope alone.
     */
    private function ensureGenerusIsManageable(?User $user, Generus $generus): void
    {
        if ($user?->hasGlobalAccess(Generus::MANAGE_PERMISSION)) {
            return;
        }

        $placementIds = $user?->scopedPlacementIds(Generus::MANAGE_PERMISSION) ?? [];

        abort_unless($placementIds !== [] && Generus::query()->whereKey($generus->id)->inPlacement($placementIds)->exists(), 404);
    }

    private function generateRegistrationNumber(): string
    {
        $prefix = now()->format('ym');
        $lastNumber = Generus::withTrashed()
            ->where('registration_number', 'like', $prefix.'%')
            ->orderByDesc('registration_number')
            ->value('registration_number');

        $sequence = $lastNumber !== null && preg_match('/^'.preg_quote($prefix, '/').'(\d{4})$/', $lastNumber, $matches)
            ? (int) $matches[1] + 1
            : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    private function generateRecordNumber(): string
    {
        $lastNumber = Generus::withTrashed()
            ->whereNotNull('record_number')
            ->orderByDesc('record_number')
            ->value('record_number');

        $sequence = $lastNumber !== null && ctype_digit($lastNumber)
            ? (int) $lastNumber + 1
            : 1;

        return str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
