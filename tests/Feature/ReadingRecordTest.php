<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassGrade;
use App\Models\Generus;
use App\Models\GenerusAssignment;
use App\Models\Group;
use App\Models\LearningMaterial;
use App\Models\Level;
use App\Models\MaterialCategory;
use App\Models\MaterialChapter;
use App\Models\Permission;
use App\Models\ReadingRecord;
use App\Models\Region;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Village;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReadingRecordTest extends TestCase
{
    use RefreshDatabase;

    private Village $village;

    private Village $otherVillage;

    private Group $group;

    private Group $siblingGroup;

    private Group $otherGroup;

    private Generus $generus;

    private Generus $outsider;

    protected function setUp(): void
    {
        parent::setUp();

        $region = Region::create(['name' => 'Karawang Timur', 'code' => 'KT', 'is_active' => true]);
        $this->village = Village::create(['region_id' => $region->id, 'name' => 'Desa A', 'is_active' => true]);
        $this->otherVillage = Village::create(['region_id' => $region->id, 'name' => 'Desa B', 'is_active' => true]);
        $this->group = Group::create(['village_id' => $this->village->id, 'name' => 'Kelompok A1', 'is_active' => true]);
        $this->siblingGroup = Group::create(['village_id' => $this->village->id, 'name' => 'Kelompok A2', 'is_active' => true]);
        $this->otherGroup = Group::create(['village_id' => $this->otherVillage->id, 'name' => 'Kelompok B1', 'is_active' => true]);
        $this->generus = $this->makeGenerus('BACA-1', $this->group);
        $this->outsider = $this->makeGenerus('BACA-2', $this->otherGroup);
        $this->makeReadingMaterials(['Tilawati 3', 'Tilawati 4']);
    }

    public function test_teacher_picks_a_student_directly_and_records_a_teacher_from_the_group(): void
    {
        $user = $this->makeTeacherUser();

        $response = $this->actingAs($user)->get(route('reading-records.index'))->assertOk();
        $this->assertSame([$this->generus->id], $response->viewData('roster')->pluck('id')->all());
        $response->assertDontSee('id="village_id"', false)->assertDontSee('id="group_id"', false);

        $studentPage = $this->get(route('reading-records.index', ['generus_id' => $this->generus->id]));
        $this->assertSame(['Guru Asli', 'Guru Bacaan'], $studentPage->viewData('teacherNames')->all());
        $studentPage->assertSee('<option value="Guru Bacaan" selected>', false);

        $this->post(route('reading-records.store', $this->generus), $this->payload(['teacher_name' => 'Guru Kelompok Lain']))
            ->assertSessionHasErrors('teacher_name');

        $this->post(route('reading-records.store', $this->generus), $this->payload())
            ->assertRedirect(route('reading-records.index', ['group_id' => $this->group->id, 'generus_id' => $this->generus->id]));

        $this->assertDatabaseHas('reading_records', ['generus_id' => $this->generus->id, 'material' => 'Tilawati 3', 'teacher_name' => 'Guru Asli']);

        $this->get(route('reading-records.index', ['generus_id' => $this->generus->id]))->assertSee('Tilawati 3');
        $this->get(route('reading-records.print', $this->generus))->assertOk()->assertSee('Tilawati 3');
    }

    public function test_material_defaults_to_the_students_last_entry_and_must_come_from_the_rpp(): void
    {
        ReadingRecord::create([...$this->payload(['recorded_on' => now()->subDays(2)->toDateString()]), 'generus_id' => $this->generus->id]);
        ReadingRecord::create([...$this->payload(['material' => 'Tilawati 4', 'recorded_on' => now()->subDay()->toDateString()]), 'generus_id' => $this->generus->id]);
        $this->actingAs($this->makeTeacherUser());

        $response = $this->get(route('reading-records.index', ['generus_id' => $this->generus->id]));

        $this->assertSame(['Kelas 7' => ['Tilawati 3', 'Tilawati 4', 'Iqro 1']], $response->viewData('materials')->all());
        $response->assertSee('<option value="Tilawati 4" selected>', false);

        $this->post(route('reading-records.store', $this->generus), $this->payload(['material' => 'Bukan RPP']))
            ->assertSessionHasErrors('material');
    }

    public function test_material_options_cover_the_students_class_and_the_next_one_defaulting_to_their_own_class(): void
    {
        $level = Level::create(['name' => 'Caberawit', 'code' => 'CBR', 'sort_order' => 1, 'is_active' => true]);
        $kelas7 = ClassGrade::where('name', '7')->firstOrFail();
        $kelas7->update(['level_id' => $level->id]);
        $this->makeClassMaterials('8', $level, 2, 'Al-Quran Juz 1');
        $this->makeClassMaterials('9', $level, 3, 'Al-Quran Juz 2');
        $this->generus->update(['learning_class_id' => $kelas7->id]);
        $this->actingAs($this->makeTeacherUser());

        $response = $this->get(route('reading-records.index', ['generus_id' => $this->generus->id]));

        $this->assertSame(['Kelas 7' => ['Tilawati 3', 'Tilawati 4', 'Iqro 1'], 'Kelas 8' => ['Al-Quran Juz 1']], $response->viewData('materials')->all());
        $response->assertSee('<option value="Tilawati 3" selected>', false);
        $this->post(route('reading-records.store', $this->generus), $this->payload(['material' => 'Al-Quran Juz 2']))->assertSessionHasErrors('material');
        $this->post(route('reading-records.store', $this->generus), $this->payload(['material' => 'Al-Quran Juz 1']))->assertSessionHasNoErrors();
    }

    public function test_landing_page_lists_each_students_latest_record_within_the_users_area(): void
    {
        $siblingStudent = $this->makeGenerus('BACA-3', $this->siblingGroup);
        ReadingRecord::create([...$this->payload(['recorded_on' => now()->subDays(3)->toDateString()]), 'generus_id' => $this->generus->id]);
        ReadingRecord::create([...$this->payload(['material' => 'Tilawati 4', 'recorded_on' => now()->subDay()->toDateString()]), 'generus_id' => $this->generus->id]);
        ReadingRecord::create([...$this->payload(), 'generus_id' => $this->outsider->id]);

        $response = $this->actingAs($this->makeUser(['manage-ujian'], 'village', $this->village->id))
            ->get(route('reading-records.index'))
            ->assertOk();

        $overview = $response->viewData('overview');
        $this->assertSame([$this->generus->id, $siblingStudent->id], $overview->pluck('id')->all());
        $this->assertSame('Tilawati 4', $overview->first()->latestReadingRecord->material);
        $this->assertNull($overview->last()->latestReadingRecord);
        $response->assertSee('Belum ada');
    }

    public function test_landing_page_is_sorted_by_name_and_filters_on_the_latest_record(): void
    {
        $alpha = $this->makeGenerus('BACA-4', $this->group, 'Abdul');
        $zaid = $this->makeGenerus('BACA-5', $this->group, 'Zaid');
        ReadingRecord::create([...$this->payload(['recorded_on' => now()->subDays(5)->toDateString()]), 'generus_id' => $alpha->id]);
        ReadingRecord::create([...$this->payload(['material' => 'Tilawati 4', 'result' => 'ulang', 'teacher_name' => 'Guru Bacaan']), 'generus_id' => $alpha->id]);
        ReadingRecord::create([...$this->payload(), 'generus_id' => $zaid->id]);
        $this->actingAs($this->makeUser(['manage-ujian'], 'group', $this->group->id));

        $ids = fn (array $query): array => $this->get(route('reading-records.index', $query))->viewData('overview')->pluck('id')->all();

        $this->assertSame([$alpha->id, $this->generus->id, $zaid->id], $ids([]));
        $this->assertSame([$zaid->id], $ids(['jilid' => 'Tilawati 3']));
        $this->assertSame([$alpha->id], $ids(['hasil' => 'ulang', 'guru' => 'Guru Bacaan']));
        $this->assertSame([$zaid->id], $ids(['q' => 'zai']));
    }

    public function test_summary_cards_count_and_filter_by_recency_and_result(): void
    {
        $stale = $this->makeGenerus('BACA-6', $this->group, 'Lama');
        ReadingRecord::create([...$this->payload(['result' => 'ulang']), 'generus_id' => $this->generus->id]);
        ReadingRecord::create([...$this->payload(['recorded_on' => now()->subDays(10)->toDateString()]), 'generus_id' => $stale->id]);
        $neverRecorded = $this->makeGenerus('BACA-7', $this->group, 'Baru');
        $this->actingAs($this->makeUser(['manage-ujian'], 'group', $this->group->id));

        $response = $this->get(route('reading-records.index'));
        $this->assertSame(['total' => 3, 'today' => 1, 'ulang' => 1, 'stale' => 1, 'never' => 1], $response->viewData('overviewStats'));

        $ids = fn (string $status): array => $this->get(route('reading-records.index', ['status' => $status]))->viewData('overview')->pluck('id')->all();
        $this->assertSame([$this->generus->id], $ids('hari-ini'));
        $this->assertSame([$stale->id], $ids('lama'));
        $this->assertSame([$neverRecorded->id], $ids('belum'));
    }

    public function test_village_user_only_picks_a_group_in_their_village(): void
    {
        $user = $this->makeUser(['manage-ujian'], 'village', $this->village->id);

        $response = $this->actingAs($user)->get(route('reading-records.index'))->assertOk();

        $response->assertDontSee('id="village_id"', false)->assertSee('id="group_id"', false);
        $this->assertEqualsCanonicalizing([$this->group->id, $this->siblingGroup->id], $response->viewData('groups')->pluck('id')->all());
        $this->assertNull($response->viewData('group'));
    }

    public function test_daerah_user_picks_village_then_group(): void
    {
        $user = $this->makeUser(['manage-ujian'], 'global', null);

        $this->actingAs($user)->get(route('reading-records.index'))->assertSee('id="village_id"', false)->assertSee('id="group_id"', false);

        $response = $this->get(route('reading-records.index', ['village_id' => $this->otherVillage->id, 'group_id' => $this->otherGroup->id]));
        $this->assertSame([$this->outsider->id], $response->viewData('roster')->pluck('id')->all());
    }

    public function test_records_outside_the_users_area_are_not_found(): void
    {
        $record = ReadingRecord::create([...$this->payload(), 'generus_id' => $this->outsider->id]);
        $this->actingAs($this->makeTeacherUser());

        $this->post(route('reading-records.store', $this->outsider), $this->payload())->assertNotFound();
        $this->put(route('reading-records.update', $record), $this->payload())->assertNotFound();
        $this->delete(route('reading-records.destroy', $record))->assertNotFound();
        $this->get(route('reading-records.print', $this->outsider))->assertNotFound();
        $this->assertDatabaseCount('reading_records', 1);
    }

    public function test_view_only_user_sees_records_but_cannot_write(): void
    {
        $user = $this->makeUser(['view-ujian'], 'global', null);
        ReadingRecord::create([...$this->payload(), 'generus_id' => $this->generus->id]);

        $this->actingAs($user)
            ->get(route('reading-records.index', ['group_id' => $this->group->id, 'generus_id' => $this->generus->id]))
            ->assertSee('Tilawati 3')
            ->assertDontSee('Tambah catatan');
        $this->post(route('reading-records.store', $this->generus), $this->payload())->assertForbidden();
    }

    public function test_record_by_a_former_teacher_can_still_be_updated_and_deleted(): void
    {
        $record = ReadingRecord::create([...$this->payload(['teacher_name' => 'Guru Lama']), 'generus_id' => $this->generus->id]);
        $this->actingAs($this->makeTeacherUser());

        $this->put(route('reading-records.update', $record), $this->payload(['result' => 'ulang', 'teacher_name' => 'Guru Lama']))->assertRedirect();
        $this->assertDatabaseHas('reading_records', ['id' => $record->id, 'result' => 'ulang', 'teacher_name' => 'Guru Lama']);

        $this->delete(route('reading-records.destroy', $record))->assertRedirect();
        $this->assertModelMissing($record);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->actingAs($this->makeTeacherUser())
            ->post(route('reading-records.store', $this->generus), [
                'recorded_on' => now()->addDay()->toDateString(), 'material' => '', 'page_or_verse' => '', 'result' => 'lain',
            ])
            ->assertSessionHasErrors(['recorded_on', 'material', 'page_or_verse', 'result']);
    }

    public function test_print_starts_a_new_numbered_sheet_after_thirty_records(): void
    {
        foreach (range(1, 31) as $number) {
            ReadingRecord::create([...$this->payload(), 'generus_id' => $this->generus->id, 'page_or_verse' => "Hal {$number}"]);
        }

        $this->actingAs($this->makeTeacherUser())
            ->get(route('reading-records.print', $this->generus))
            ->assertSee('<td>31</td>', false)
            ->assertSee('<td>60</td>', false)
            ->assertSee('Hal 31');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return [...['recorded_on' => now()->toDateString(), 'material' => 'Tilawati 3', 'page_or_verse' => '5', 'result' => 'lancar', 'teacher_name' => 'Guru Asli'], ...$overrides];
    }

    /**
     * @param  list<string>  $titles
     */
    private function makeReadingMaterials(array $titles): void
    {
        $classGrade = ClassGrade::create(['name' => '7', 'code' => 'K7', 'sort_order' => 1, 'is_active' => true]);
        $academicYear = AcademicYear::create(['name' => '2026/2027', 'code' => '2627', 'start_year' => 2026, 'end_year' => 2027, 'is_active' => true]);
        $semester = Semester::create(['academic_year_id' => $academicYear->id, 'name' => '1', 'code' => 'S1', 'sort_order' => 1, 'is_active' => true]);
        $category = MaterialCategory::create(['class_grade_id' => $classGrade->id, 'semester_id' => $semester->id, 'name' => 'Baca', 'code' => 'BACA', 'sort_order' => 1, 'is_active' => true]);
        $chapter = MaterialChapter::create(['material_category_id' => $category->id, 'name' => 'Tilawati', 'code' => 'TLW', 'sort_order' => 1, 'is_active' => true]);

        foreach ($titles as $index => $title) {
            LearningMaterial::create(['material_chapter_id' => $chapter->id, 'title' => $title, 'code' => "TLW-{$index}", 'sort_order' => $index, 'is_active' => true]);
        }

        $otherCategory = MaterialCategory::create(['class_grade_id' => $classGrade->id, 'semester_id' => $semester->id, 'name' => 'Lain', 'code' => 'LAIN', 'sort_order' => 2, 'is_active' => true]);
        $otherChapter = MaterialChapter::create(['material_category_id' => $otherCategory->id, 'name' => 'Campuran', 'code' => 'CMP', 'sort_order' => 1, 'is_active' => true]);
        LearningMaterial::create(['material_chapter_id' => $otherChapter->id, 'title' => 'Iqro 1', 'code' => 'CMP-1', 'jenis' => 'bacaan', 'sort_order' => 1, 'is_active' => true]);
        LearningMaterial::create(['material_chapter_id' => $otherChapter->id, 'title' => 'Doa Makan', 'code' => 'CMP-2', 'jenis' => 'hafalan', 'sort_order' => 2, 'is_active' => true]);
    }

    private function makeClassMaterials(string $name, Level $level, int $sortOrder, string $title): ClassGrade
    {
        $classGrade = ClassGrade::create(['name' => $name, 'code' => "K{$name}", 'level_id' => $level->id, 'sort_order' => $sortOrder, 'is_active' => true]);
        $category = MaterialCategory::create(['class_grade_id' => $classGrade->id, 'semester_id' => Semester::value('id'), 'name' => 'Baca', 'code' => 'BACA', 'sort_order' => 1, 'is_active' => true]);
        $chapter = MaterialChapter::create(['material_category_id' => $category->id, 'name' => 'Quran', 'code' => "QRN{$name}", 'sort_order' => 1, 'is_active' => true]);
        LearningMaterial::create(['material_chapter_id' => $chapter->id, 'title' => $title, 'code' => "QRN{$name}-1", 'sort_order' => 1, 'is_active' => true]);

        return $classGrade;
    }

    private function makeGenerus(string $number, Group $group, ?string $name = null): Generus
    {
        $generus = Generus::create(['registration_number' => $number, 'full_name' => $name ?? "Murid {$number}", 'status' => 'active']);
        GenerusAssignment::create(['generus_id' => $generus->id, 'group_id' => $group->id, 'assigned_at' => now()]);

        return $generus;
    }

    private function makeTeacherUser(): User
    {
        $this->seed(RolePermissionSeeder::class);
        Teacher::create(['registration_number' => '260199008', 'name' => 'Guru Asli', 'gender' => 'female', 'status' => 'active', 'group_id' => $this->group->id]);
        Teacher::create(['registration_number' => '260199007', 'name' => 'Guru Kelompok Lain', 'gender' => 'male', 'status' => 'active', 'group_id' => $this->otherGroup->id]);
        Teacher::create(['registration_number' => '260199009', 'name' => 'Guru Bacaan', 'gender' => 'male', 'status' => 'active', 'group_id' => $this->group->id]);

        return User::where('username', '260199009')->firstOrFail();
    }

    /**
     * @param  list<string>  $permissions
     */
    private function makeUser(array $permissions, string $scopeType, ?int $scopeId): User
    {
        $role = Role::create(['name' => 'Peran Uji', 'slug' => 'peran-uji', 'is_active' => true]);

        foreach ($permissions as $slug) {
            $permission = Permission::firstOrCreate(['slug' => $slug], ['name' => $slug, 'module' => 'ujian', 'is_active' => true]);
            $role->permissions()->syncWithoutDetaching([$permission->id]);
        }

        $user = User::create(['name' => 'Pengguna Uji', 'email' => 'uji@ppg.test', 'password' => Hash::make('password123'), 'status' => 'active']);
        $user->assignRole($role->id, $scopeType, $scopeId);

        return $user;
    }
}
