<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ActivitySchedule;
use App\Models\Announcement;
use App\Models\ClassGrade;
use App\Models\Evaluation;
use App\Models\EvaluationScore;
use App\Models\FollowUp;
use App\Models\Generus;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\MaterialChapter;
use App\Models\Milestone;
use App\Models\Munaqosah;
use App\Models\Musyawaroh;
use App\Models\Permission;
use App\Models\ReportCard;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Teacher;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ListFilterTest extends TestCase
{
    use RefreshDatabase;

    private Semester $firstSemester;

    private Semester $secondSemester;

    private Generus $ahmad;

    private Generus $budi;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin', 'is_active' => true]);
        foreach (['manage-ujian', 'manage-evaluations', 'manage-munaqosah', 'manage-report-cards', 'manage-follow-ups', 'manage-milestones', 'manage-activity-schedules', 'manage-tasks', 'manage-users', 'manage-communication', 'manage-announcements'] as $slug) {
            $role->permissions()->attach(Permission::create(['name' => $slug, 'slug' => $slug, 'module' => 'test', 'is_active' => true])->id);
        }
        $user = User::create(['name' => 'Admin', 'email' => 'admin-filter@ppg.test', 'password' => Hash::make('password123'), 'status' => 'active']);
        $user->assignRole($role->id, 'global', null);
        $this->actingAs($user);

        $year = AcademicYear::create(['name' => '2026/2027', 'code' => '2627', 'start_year' => 2026, 'end_year' => 2027, 'is_active' => true]);
        $this->firstSemester = Semester::create(['academic_year_id' => $year->id, 'name' => '1', 'code' => 'S1', 'sort_order' => 1, 'is_active' => true]);
        $this->secondSemester = Semester::create(['academic_year_id' => $year->id, 'name' => '2', 'code' => 'S2', 'sort_order' => 2, 'is_active' => true]);
        $this->ahmad = Generus::create(['registration_number' => 'F-1', 'full_name' => 'Ahmad Fauzi', 'status' => 'active']);
        $this->budi = Generus::create(['registration_number' => 'F-2', 'full_name' => 'Budi Santoso', 'status' => 'active']);
    }

    public function test_ujian_list_searches_by_student_name_and_filters_by_semester(): void
    {
        $ahmadFirst = $this->ujian($this->ahmad, $this->firstSemester);
        $this->ujian($this->ahmad, $this->secondSemester);
        $this->ujian($this->budi, $this->firstSemester);

        $ids = $this->get(route('ujians.index', ['q' => 'fauz', 'semester' => $this->firstSemester->id]))->assertOk()->viewData('ujians')->pluck('id')->all();

        $this->assertSame([$ahmadFirst->id], $ids);
    }

    public function test_munaqosah_list_filters_by_decision(): void
    {
        $naik = $this->munaqosah($this->ahmad, 'naik');
        $this->munaqosah($this->budi, 'tinggal');

        $this->assertSame([$naik->id], $this->get(route('munaqosahs.index', ['keputusan' => 'naik']))->viewData('munaqosahs')->pluck('id')->all());
    }

    public function test_report_card_list_searches_by_student_and_filters_by_predicate(): void
    {
        $ahmadCard = ReportCard::create(['generus_id' => $this->ahmad->id, 'academic_year_id' => $this->firstSemester->academic_year_id, 'semester_id' => $this->firstSemester->id, 'final_score' => 90, 'predicate' => 'Sangat Baik']);
        ReportCard::create(['generus_id' => $this->budi->id, 'academic_year_id' => $this->firstSemester->academic_year_id, 'semester_id' => $this->firstSemester->id, 'final_score' => 70, 'predicate' => 'Cukup']);

        $this->assertSame([$ahmadCard->id], $this->get(route('report-cards.index', ['predikat' => 'Sangat Baik']))->viewData('reportCards')->pluck('id')->all());
        $this->assertSame([$ahmadCard->id], $this->get(route('report-cards.index', ['q' => 'ahmad']))->viewData('reportCards')->pluck('id')->all());
    }

    public function test_evaluation_lists_filter_by_status_and_by_evaluation(): void
    {
        $teacher = Teacher::create(['registration_number' => '260199100', 'name' => 'Guru Evaluasi', 'gender' => 'male', 'status' => 'active']);
        $classGrade = ClassGrade::create(['name' => '1', 'code' => 'K1', 'sort_order' => 1, 'is_active' => true]);
        $category = MaterialCategory::create(['class_grade_id' => $classGrade->id, 'semester_id' => $this->firstSemester->id, 'name' => 'Hafalan', 'code' => 'HFL', 'sort_order' => 1, 'is_active' => true]);
        $chapter = MaterialChapter::create(['material_category_id' => $category->id, 'name' => 'Doa', 'code' => 'DOA', 'sort_order' => 1, 'is_active' => true]);
        $material = LearningMaterial::create(['material_chapter_id' => $chapter->id, 'title' => 'Doa Makan', 'code' => 'DOA-1', 'sort_order' => 1, 'is_active' => true]);
        $period = ['teacher_id' => $teacher->id, 'material_id' => $material->id, 'semester_id' => $this->firstSemester->id, 'academic_year_id' => $this->firstSemester->academic_year_id];
        $quiz = Evaluation::create([...$period, 'title' => 'Kuis Doa', 'type' => 'quiz', 'status' => 'completed']);
        $exam = Evaluation::create([...$period, 'title' => 'Ujian Hafalan', 'type' => 'exam', 'status' => 'scheduled']);
        $quizScore = EvaluationScore::create(['evaluation_id' => $quiz->id, 'generus_id' => $this->ahmad->id, 'score' => 80]);
        EvaluationScore::create(['evaluation_id' => $exam->id, 'generus_id' => $this->ahmad->id, 'score' => 70]);

        $this->assertSame([$quiz->id], $this->get(route('evaluations.index', ['status_evaluasi' => 'completed']))->viewData('evaluations')->pluck('id')->all());
        $this->assertSame([$exam->id], $this->get(route('evaluations.index', ['q' => 'hafalan']))->viewData('evaluations')->pluck('id')->all());
        $this->assertSame([$quizScore->id], $this->get(route('evaluation-scores.index', ['evaluasi' => $quiz->id]))->viewData('scores')->pluck('id')->all());
    }

    public function test_follow_up_and_milestone_lists_filter_by_priority_and_status(): void
    {
        $teacher = Teacher::create(['registration_number' => '260199101', 'name' => 'Guru Tindak', 'gender' => 'male', 'status' => 'active']);
        $urgent = FollowUp::create(['generus_id' => $this->ahmad->id, 'teacher_id' => $teacher->id, 'title' => 'Sering absen', 'follow_up_date' => now(), 'priority' => 'high', 'status' => 'scheduled']);
        FollowUp::create(['generus_id' => $this->budi->id, 'teacher_id' => $teacher->id, 'title' => 'Bacaan', 'follow_up_date' => now(), 'priority' => 'low', 'status' => 'done']);
        $achieved = Milestone::create(['generus_id' => $this->budi->id, 'academic_year_id' => $this->firstSemester->academic_year_id, 'semester_id' => $this->firstSemester->id, 'title' => 'Khatam Iqro', 'achievement_date' => now(), 'status' => 'achieved']);
        Milestone::create(['generus_id' => $this->ahmad->id, 'academic_year_id' => $this->firstSemester->academic_year_id, 'semester_id' => $this->firstSemester->id, 'title' => 'Hafal Juz 30', 'achievement_date' => now(), 'status' => 'pending']);

        $this->assertSame([$urgent->id], $this->get(route('follow-ups.index', ['prioritas' => 'high']))->viewData('followUps')->pluck('id')->all());
        $this->assertSame([$achieved->id], $this->get(route('milestones.index', ['status_milestone' => 'achieved', 'q' => 'iqro']))->viewData('milestones')->pluck('id')->all());
    }

    public function test_activity_schedules_and_musyawaroh_are_searchable_and_musyawaroh_filters_by_month(): void
    {
        $rapat = ActivitySchedule::create(['title' => 'Rapat Pengurus', 'type' => 'meeting', 'scheduled_at' => now(), 'status' => 'planned']);
        ActivitySchedule::create(['title' => 'Pelatihan Guru', 'type' => 'training', 'scheduled_at' => now(), 'status' => 'planned']);
        $december = Musyawaroh::create(['title' => 'Musyawaroh Desember', 'meeting_date' => '2026-12-10', 'created_by_id' => auth()->id()]);
        Musyawaroh::create(['title' => 'Musyawaroh November', 'meeting_date' => '2026-11-10', 'created_by_id' => auth()->id()]);

        $this->assertSame([$rapat->id], $this->get(route('activity-schedules.index', ['q' => 'rapat']))->viewData('activitySchedules')->pluck('id')->all());
        $musyawaroh = $this->get(route('musyawaroh.index', ['bulan' => '2026-12']))->assertOk();
        $this->assertSame([$december->id], $musyawaroh->viewData('musyawarohs')->pluck('id')->all());
        $this->assertSame(['2026-12', '2026-11'], array_keys($musyawaroh->viewData('monthOptions')));
    }

    public function test_role_list_filters_by_permission_and_announcements_by_status(): void
    {
        $permission = Permission::where('slug', 'manage-ujian')->firstOrFail();
        $penguji = Role::create(['name' => 'Penguji', 'slug' => 'penguji', 'is_active' => true]);
        $penguji->permissions()->attach($permission->id);
        Role::create(['name' => 'Tamu', 'slug' => 'tamu', 'is_active' => true]);

        $roleIds = $this->get(route('roles.index', ['hak_akses' => $permission->id, 'q' => 'uji']))->assertOk()->viewData('roles')->pluck('id')->all();
        $this->assertSame([$penguji->id], $roleIds);

        $draft = Announcement::create(['user_id' => auth()->id(), 'title' => 'Draf Pengumuman', 'body' => 'Isi', 'status' => 'draft', 'template' => 'default']);
        Announcement::create(['user_id' => auth()->id(), 'title' => 'Terbit', 'body' => 'Isi', 'status' => 'published', 'template' => 'default', 'published_at' => now()]);
        $this->assertSame([$draft->id], $this->get(route('announcements.index', ['status_berita' => 'draft']))->assertOk()->viewData('announcements')->pluck('id')->all());
    }

    public function test_search_wildcards_are_matched_literally(): void
    {
        $this->ujian($this->ahmad, $this->firstSemester);

        $this->assertCount(0, $this->get(route('ujians.index', ['q' => '%']))->viewData('ujians'));
    }

    private function ujian(Generus $generus, Semester $semester): Ujian
    {
        return Ujian::create(['generus_id' => $generus->id, 'academic_year_id' => $semester->academic_year_id, 'semester_id' => $semester->id, 'title' => 'Ujian Harian', 'type' => 'harian', 'score' => 80, 'status' => 'completed']);
    }

    private function munaqosah(Generus $generus, string $decision): Munaqosah
    {
        return Munaqosah::create(['generus_id' => $generus->id, 'academic_year_id' => $this->firstSemester->academic_year_id, 'semester_id' => $this->firstSemester->id, 'title' => 'Munaqosah', 'type' => 'semester-final', 'score' => 85, 'decision' => $decision, 'status' => 'completed']);
    }
}
