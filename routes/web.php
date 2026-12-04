<?php

use App\Http\Controllers\ActivityExecutionController;
use App\Http\Controllers\ActivityScheduleController;
use App\Http\Controllers\AdditionalRoleController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AnnualAuditController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DefaultScheduleController;
use App\Http\Controllers\DownloadFileController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EvaluationScoreController;
use App\Http\Controllers\FaceEnrollmentController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\GenerusController;
use App\Http\Controllers\GroupDefaultScheduleController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\KontrolController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LandingSettingController;
use App\Http\Controllers\LearningJournalController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\LearningSessionController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MasterData\MasterDataController;
use App\Http\Controllers\MaterialCategoryController;
use App\Http\Controllers\MaterialChapterController;
use App\Http\Controllers\MaterialClassificationController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\MunaqosahAccelerationRequestController;
use App\Http\Controllers\MunaqosahController;
use App\Http\Controllers\MunaqosahScheduleController;
use App\Http\Controllers\MusyawarohController;
use App\Http\Controllers\NotulenController;
use App\Http\Controllers\OrganizationUnitController;
use App\Http\Controllers\ParentCommunicationController;
use App\Http\Controllers\PersonalityItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressTrackController;
use App\Http\Controllers\ReadingRecordController;
use App\Http\Controllers\RegistrationApprovalController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\ReportCardGroupConfirmationController;
use App\Http\Controllers\ReportCardPublicationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SessionAttendanceController;
use App\Http\Controllers\SessionAttendanceScanController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherStudentController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');

Route::get('/tutorial', [TutorialController::class, 'index'])->name('tutorial');

Route::get('/privasi', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/syarat-ketentuan', [LegalController::class, 'terms'])->name('legal.terms');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/login/rfid', [LoginController::class, 'rfid'])->middleware('throttle:10,1')->name('login.rfid');
    Route::post('/login/face', [LoginController::class, 'face'])->middleware('throttle:10,1')->name('login.face');
    Route::get('/login/google', [LoginController::class, 'redirectToGoogle'])->name('login.google');
    Route::get('/login/google/callback', [LoginController::class, 'handleGoogleCallback'])->name('login.google.callback');
    Route::get('/register', [RegistrationController::class, 'create'])->name('register');
    Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/users/{user}/photo', [ProfileController::class, 'photo'])->name('users.photo');
    Route::get('/profile/additional-role', [AdditionalRoleController::class, 'create'])->name('profile.additional-role.create');
    Route::post('/profile/additional-role', [AdditionalRoleController::class, 'store'])->name('profile.additional-role.store');
});

// Publicly reachable, read-only for anonymous visitors covered by the guest role permissions.
Route::middleware(['permission:view-dashboard'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

// Publicly reachable, read-only for anonymous visitors covered by the guest role permissions.
Route::middleware(['permission:view-announcements,manage-announcements'])->group(function () {
    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->name('announcements.index');
    Route::get('/announcements/export', [AnnouncementController::class, 'export'])
        ->name('announcements.export');
});

Route::middleware(['auth', 'permission:manage-announcements'])->group(function () {
    Route::post('/announcements', [AnnouncementController::class, 'store'])
        ->name('announcements.store');
    Route::post('/announcements/import', [AnnouncementController::class, 'import'])
        ->name('announcements.import');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
        ->whereNumber('announcement')
        ->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
        ->whereNumber('announcement')
        ->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
        ->whereNumber('announcement')
        ->name('announcements.destroy');
});

Route::middleware(['auth', 'permission:manage-users'])->group(function () {
    Route::get('/pengaturan/landing-page', [LandingSettingController::class, 'edit'])
        ->name('landing-settings.edit');
    Route::put('/pengaturan/landing-page', [LandingSettingController::class, 'update'])
        ->name('landing-settings.update');
    Route::delete('/pengaturan/landing-page', [LandingSettingController::class, 'destroy'])
        ->name('landing-settings.destroy');
    Route::put('/pengaturan/landing-page/kontak', [LandingSettingController::class, 'updateContact'])
        ->name('landing-settings.contact.update');

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');
    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->whereNumber('user')
        ->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->whereNumber('user')
        ->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->whereNumber('user')
        ->name('users.destroy');
    Route::get('/users/export', [UserController::class, 'export'])
        ->name('users.export');
    Route::post('/users/import', [UserController::class, 'import'])
        ->name('users.import');

    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])
        ->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->whereNumber('role')
        ->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->whereNumber('role')
        ->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->whereNumber('role')
        ->name('roles.destroy');
    Route::get('/roles/export', [RoleController::class, 'export'])
        ->name('roles.export');
    Route::post('/roles/import', [RoleController::class, 'import'])
        ->name('roles.import');
});

Route::middleware(['auth', 'permission:manage-users'])->group(function () {
    Route::get('/face-enrollment', [FaceEnrollmentController::class, 'index'])
        ->name('face-enrollment.index');
    Route::get('/face-enrollment/{type}/{id}/photo', [FaceEnrollmentController::class, 'photo'])
        ->whereIn('type', ['generus', 'teacher'])
        ->whereNumber('id')
        ->name('face-enrollment.photo');
    Route::post('/face-enrollment/{type}/{id}', [FaceEnrollmentController::class, 'store'])
        ->whereIn('type', ['generus', 'teacher'])
        ->whereNumber('id')
        ->name('face-enrollment.store');
});

Route::middleware(['auth', 'permission:view-reports'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');
});

Route::middleware(['auth', 'permission:view-master-data'])->group(function () {
    Route::get('/master-data', [MasterDataController::class, 'index'])
        ->name('master-data.index');
    Route::get('/master-data/villages', [MasterDataController::class, 'villages'])
        ->name('master-data.villages.index');
    Route::get('/master-data/groups', [MasterDataController::class, 'groups'])
        ->name('master-data.groups.index');
    Route::get('/master-data/levels', [MasterDataController::class, 'levels'])
        ->name('master-data.levels.index');
    Route::get('/master-data/class-grades', [MasterDataController::class, 'classGrades'])
        ->name('master-data.class-grades.index');
    Route::get('/master-data/academic-years', [MasterDataController::class, 'academicYears'])
        ->name('master-data.academic-years.index');
    Route::get('/master-data/semesters', [MasterDataController::class, 'semesters'])
        ->name('master-data.semesters.index');
    Route::get('/master-data/grade-scales', [MasterDataController::class, 'gradeScales'])
        ->name('master-data.grade-scales.index');
    Route::get('/master-data/dapukans', [MasterDataController::class, 'dapukans'])
        ->name('master-data.dapukans.index');
    Route::get('/master-data/activity-types', [MasterDataController::class, 'activityTypes'])
        ->name('master-data.activity-types.index');
});

Route::middleware(['auth', 'permission:manage-master-data'])->group(function () {
    Route::get('/master-data/{page}/export', [MasterDataController::class, 'export'])
        ->whereIn('page', ['villages', 'groups', 'levels', 'class-grades', 'academic-years', 'semesters', 'grade-scales', 'dapukans'])
        ->name('master-data.export');
    Route::post('/master-data/{page}/import', [MasterDataController::class, 'import'])
        ->whereIn('page', ['villages', 'groups', 'levels', 'class-grades', 'academic-years', 'semesters', 'grade-scales', 'dapukans'])
        ->name('master-data.import');
    Route::post('/master-data/villages', [MasterDataController::class, 'storeVillage'])
        ->name('master-data.villages.store');
    Route::put('/master-data/villages/{village}', [MasterDataController::class, 'updateVillage'])
        ->name('master-data.villages.update');
    Route::delete('/master-data/villages/{village}', [MasterDataController::class, 'destroyVillage'])
        ->name('master-data.villages.destroy');
    Route::post('/master-data/groups', [MasterDataController::class, 'storeGroup'])
        ->name('master-data.groups.store');
    Route::put('/master-data/groups/{group}', [MasterDataController::class, 'updateGroup'])
        ->name('master-data.groups.update');
    Route::delete('/master-data/groups/{group}', [MasterDataController::class, 'destroyGroup'])
        ->name('master-data.groups.destroy');
    Route::post('/master-data/levels', [MasterDataController::class, 'storeLevel'])
        ->name('master-data.levels.store');
    Route::put('/master-data/levels/{level}', [MasterDataController::class, 'updateLevel'])
        ->name('master-data.levels.update');
    Route::delete('/master-data/levels/{level}', [MasterDataController::class, 'destroyLevel'])
        ->name('master-data.levels.destroy');
    Route::post('/master-data/class-grades', [MasterDataController::class, 'storeClassGrade'])
        ->name('master-data.class-grades.store');
    Route::put('/master-data/class-grades/{classGrade}', [MasterDataController::class, 'updateClassGrade'])
        ->name('master-data.class-grades.update');
    Route::delete('/master-data/class-grades/{classGrade}', [MasterDataController::class, 'destroyClassGrade'])
        ->name('master-data.class-grades.destroy');
    Route::post('/master-data/academic-years', [MasterDataController::class, 'storeAcademicYear'])
        ->name('master-data.academic-years.store');
    Route::put('/master-data/academic-years/{academicYear}', [MasterDataController::class, 'updateAcademicYear'])
        ->name('master-data.academic-years.update');
    Route::delete('/master-data/academic-years/{academicYear}', [MasterDataController::class, 'destroyAcademicYear'])
        ->name('master-data.academic-years.destroy');
    Route::post('/master-data/semesters', [MasterDataController::class, 'storeSemester'])
        ->name('master-data.semesters.store');
    Route::put('/master-data/semesters/{semester}', [MasterDataController::class, 'updateSemester'])
        ->name('master-data.semesters.update');
    Route::delete('/master-data/semesters/{semester}', [MasterDataController::class, 'destroySemester'])
        ->name('master-data.semesters.destroy');
    Route::post('/master-data/grade-scales', [MasterDataController::class, 'storeGradeScale'])
        ->name('master-data.grade-scales.store');
    Route::put('/master-data/grade-scales/{gradeScale}', [MasterDataController::class, 'updateGradeScale'])
        ->name('master-data.grade-scales.update');
    Route::delete('/master-data/grade-scales/{gradeScale}', [MasterDataController::class, 'destroyGradeScale'])
        ->name('master-data.grade-scales.destroy');
    Route::post('/master-data/dapukans', [MasterDataController::class, 'storeDapukan'])
        ->name('master-data.dapukans.store');
    Route::put('/master-data/dapukans/{dapukan}', [MasterDataController::class, 'updateDapukan'])
        ->name('master-data.dapukans.update');
    Route::delete('/master-data/dapukans/{dapukan}', [MasterDataController::class, 'destroyDapukan'])
        ->name('master-data.dapukans.destroy');
    Route::post('/master-data/activity-types', [MasterDataController::class, 'storeActivityType'])
        ->name('master-data.activity-types.store');
    Route::put('/master-data/activity-types/{activityType}', [MasterDataController::class, 'updateActivityType'])
        ->whereNumber('activityType')
        ->name('master-data.activity-types.update');
    Route::delete('/master-data/activity-types/{activityType}', [MasterDataController::class, 'destroyActivityType'])
        ->whereNumber('activityType')
        ->name('master-data.activity-types.destroy');
});

// Publicly reachable, read-only for anonymous visitors covered by the guest role permissions.
Route::middleware(['permission:view-generus,manage-generus'])->group(function () {
    Route::get('/generus', [GenerusController::class, 'index'])
        ->name('generus.index');
    Route::get('/generus/{generus}', [GenerusController::class, 'show'])
        ->whereNumber('generus')
        ->name('generus.show');
    Route::get('/generus/{generus}/photo', [GenerusController::class, 'photo'])
        ->whereNumber('generus')
        ->name('generus.photo');
});

// Export mirrors the index's visibility scope, but requires login since it downloads the full data set.
Route::middleware(['auth', 'permission:view-generus,manage-generus'])->group(function () {
    Route::get('/generus/export', [GenerusController::class, 'export'])
        ->name('generus.export');
});

Route::middleware(['auth', 'permission:manage-generus'])->group(function () {
    Route::get('/generus/create', [GenerusController::class, 'create'])
        ->name('generus.create');
    Route::post('/generus', [GenerusController::class, 'store'])
        ->name('generus.store');
    Route::get('/generus/parent-suggestions', [GenerusController::class, 'parentSuggestions'])
        ->name('generus.parent-suggestions');
    Route::get('/generus/pending-transfers', [GenerusController::class, 'pendingTransfers'])
        ->name('generus.pending-transfers');
    Route::post('/generus/receive-transfer', [GenerusController::class, 'receiveTransfer'])
        ->name('generus.receive-transfer');
    Route::post('/generus/import', [GenerusController::class, 'import'])
        ->name('generus.import');
    Route::get('/generus/{generus}/id-card', [GenerusController::class, 'idCard'])
        ->whereNumber('generus')
        ->name('generus.id-card');
    Route::get('/generus/{generus}/edit', [GenerusController::class, 'edit'])
        ->whereNumber('generus')
        ->name('generus.edit');
    Route::put('/generus/{generus}', [GenerusController::class, 'update'])
        ->whereNumber('generus')
        ->name('generus.update');
    Route::delete('/generus/{generus}', [GenerusController::class, 'destroy'])
        ->whereNumber('generus')
        ->name('generus.destroy');
});

// Publicly reachable, read-only for anonymous visitors covered by the guest role permissions.
Route::middleware(['permission:view-teachers,manage-teachers'])->group(function () {
    Route::get('/teachers', [TeacherController::class, 'index'])
        ->name('teachers.index');
    Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])
        ->whereNumber('teacher')
        ->name('teachers.show');
    Route::get('/teachers/{teacher}/photo', [TeacherController::class, 'photo'])
        ->whereNumber('teacher')
        ->name('teachers.photo');
});

Route::middleware(['auth', 'permission:manage-teachers'])->group(function () {
    Route::get('/teachers/{teacher}/students', [TeacherStudentController::class, 'edit'])
        ->whereNumber('teacher')
        ->name('teachers.students.edit');
    Route::put('/teachers/{teacher}/students', [TeacherStudentController::class, 'update'])
        ->whereNumber('teacher')
        ->name('teachers.students.update');
    Route::get('/teachers/export', [TeacherController::class, 'export'])
        ->name('teachers.export');
    Route::post('/teachers/import', [TeacherController::class, 'import'])
        ->name('teachers.import');
    Route::post('/teachers', [TeacherController::class, 'store'])
        ->name('teachers.store');
    Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])
        ->whereNumber('teacher')
        ->name('teachers.edit');
    Route::get('/teachers/{teacher}/id-card', [TeacherController::class, 'idCard'])
        ->whereNumber('teacher')
        ->name('teachers.id-card');
    Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])
        ->whereNumber('teacher')
        ->name('teachers.update');
    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])
        ->whereNumber('teacher')
        ->name('teachers.destroy');
});

// Publicly reachable, read-only for anonymous visitors covered by the guest role permissions.
Route::middleware(['permission:view-guardians,manage-guardians'])->group(function () {
    Route::get('/guardians', [GuardianController::class, 'index'])
        ->name('guardians.index');
});

Route::middleware(['auth', 'permission:manage-guardians'])->group(function () {
    Route::get('/guardians/export', [GuardianController::class, 'export'])
        ->name('guardians.export');
    Route::post('/guardians/import', [GuardianController::class, 'import'])
        ->name('guardians.import');
    Route::post('/guardians', [GuardianController::class, 'store'])
        ->name('guardians.store');
    Route::get('/guardians/{guardian}/edit', [GuardianController::class, 'edit'])
        ->whereNumber('guardian')
        ->name('guardians.edit');
    Route::put('/guardians/{guardian}', [GuardianController::class, 'update'])
        ->whereNumber('guardian')
        ->name('guardians.update');
    Route::delete('/guardians/{guardian}', [GuardianController::class, 'destroy'])
        ->whereNumber('guardian')
        ->name('guardians.destroy');
});

Route::middleware(['auth', 'permission:view-learning-materials,manage-learning-materials'])->group(function () {
    Route::get('/material-categories', [MaterialCategoryController::class, 'index'])
        ->name('material-categories.index');
    Route::get('/material-categories/export', [MaterialCategoryController::class, 'export'])
        ->name('material-categories.export');
    Route::get('/material-chapters', [MaterialChapterController::class, 'index'])
        ->name('material-chapters.index');
    Route::get('/material-chapters/export', [MaterialChapterController::class, 'export'])
        ->name('material-chapters.export');
    Route::get('/learning-materials', [LearningMaterialController::class, 'index'])
        ->name('learning-materials.index');
    Route::get('/learning-materials/export', [LearningMaterialController::class, 'export'])
        ->name('learning-materials.export');
    Route::get('/material-classifications', [MaterialClassificationController::class, 'index'])
        ->name('material-classifications.index');
});

Route::middleware(['auth', 'permission:view-personality-items,manage-personality-items'])->group(function () {
    Route::get('/personality-items', [PersonalityItemController::class, 'index'])
        ->name('personality-items.index');
});

Route::middleware(['permission:view-download-files,manage-download-files'])->group(function () {
    Route::get('/download-files', [DownloadFileController::class, 'index'])
        ->name('download-files.index');
});

Route::middleware(['auth', 'permission:manage-download-files'])->group(function () {
    Route::post('/download-files', [DownloadFileController::class, 'store'])
        ->name('download-files.store');
    Route::put('/download-files/{download_file}', [DownloadFileController::class, 'update'])
        ->name('download-files.update');
    Route::delete('/download-files/{download_file}', [DownloadFileController::class, 'destroy'])
        ->name('download-files.destroy');
});

Route::middleware(['auth', 'permission:manage-learning-materials'])->group(function () {
    Route::post('/material-categories', [MaterialCategoryController::class, 'store'])
        ->name('material-categories.store');
    Route::put('/material-categories/{material_category}', [MaterialCategoryController::class, 'update'])
        ->name('material-categories.update');
    Route::delete('/material-categories/{material_category}', [MaterialCategoryController::class, 'destroy'])
        ->name('material-categories.destroy');
    Route::post('/material-categories/import', [MaterialCategoryController::class, 'import'])
        ->name('material-categories.import');
    Route::post('/material-chapters', [MaterialChapterController::class, 'store'])
        ->name('material-chapters.store');
    Route::put('/material-chapters/{material_chapter}', [MaterialChapterController::class, 'update'])
        ->name('material-chapters.update');
    Route::delete('/material-chapters/{material_chapter}', [MaterialChapterController::class, 'destroy'])
        ->name('material-chapters.destroy');
    Route::post('/material-chapters/import', [MaterialChapterController::class, 'import'])
        ->name('material-chapters.import');
    Route::post('/learning-materials', [LearningMaterialController::class, 'store'])
        ->name('learning-materials.store');
    Route::put('/learning-materials/{learning_material}', [LearningMaterialController::class, 'update'])
        ->name('learning-materials.update');
    Route::delete('/learning-materials/{learning_material}', [LearningMaterialController::class, 'destroy'])
        ->name('learning-materials.destroy');
    Route::post('/learning-materials/import', [LearningMaterialController::class, 'import'])
        ->name('learning-materials.import');
    Route::put('/material-classifications/{learning_material}', [MaterialClassificationController::class, 'update'])
        ->name('material-classifications.update');
});

Route::middleware(['auth', 'permission:manage-personality-items'])->group(function () {
    Route::post('/personality-items', [PersonalityItemController::class, 'store'])
        ->name('personality-items.store');
    Route::put('/personality-items/{personality_item}', [PersonalityItemController::class, 'update'])
        ->name('personality-items.update');
    Route::delete('/personality-items/{personality_item}', [PersonalityItemController::class, 'destroy'])
        ->name('personality-items.destroy');
});

Route::middleware(['auth', 'permission:view-learning-sessions,manage-learning-sessions'])->group(function () {
    Route::get('/learning-sessions', [LearningSessionController::class, 'index'])
        ->name('learning-sessions.index');
    Route::get('/learning-sessions/export', [LearningSessionController::class, 'export'])
        ->name('learning-sessions.export');
    Route::get('/default-schedules', [DefaultScheduleController::class, 'index'])
        ->name('default-schedules.index');
});

Route::middleware(['auth', 'permission:manage-learning-sessions'])->group(function () {
    Route::post('/learning-sessions', [LearningSessionController::class, 'store'])
        ->name('learning-sessions.store');
    Route::delete('/learning-sessions/{learningSession}', [LearningSessionController::class, 'destroy'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.destroy');
    Route::put('/default-schedules', [DefaultScheduleController::class, 'update'])
        ->name('default-schedules.update');
    Route::post('/default-schedules/{defaultSchedule}/exceptions', [DefaultScheduleController::class, 'storeException'])
        ->whereNumber('defaultSchedule')
        ->name('default-schedules.exceptions.store');
    Route::delete('/default-schedule-exceptions/{defaultScheduleException}', [DefaultScheduleController::class, 'destroyException'])
        ->whereNumber('defaultScheduleException')
        ->name('default-schedules.exceptions.destroy');
});

Route::middleware(['auth', 'permission:manage-own-learning-sessions'])->group(function () {
    Route::post('/learning-sessions/own', [LearningSessionController::class, 'storeOwn'])
        ->name('learning-sessions.store-own');
    Route::post('/learning-sessions/own-village', [LearningSessionController::class, 'storeOwnVillage'])
        ->name('learning-sessions.store-own-village');
});

Route::middleware(['auth', 'permission:manage-own-default-schedule'])->group(function () {
    Route::get('/group-default-schedules', [GroupDefaultScheduleController::class, 'index'])
        ->name('group-default-schedules.index');
    Route::put('/group-default-schedules', [GroupDefaultScheduleController::class, 'update'])
        ->name('group-default-schedules.update');
    Route::post('/group-default-schedules/{groupDefaultSchedule}/exceptions', [GroupDefaultScheduleController::class, 'storeException'])
        ->whereNumber('groupDefaultSchedule')
        ->name('group-default-schedules.exceptions.store');
    Route::delete('/group-default-schedule-exceptions/{groupDefaultScheduleException}', [GroupDefaultScheduleController::class, 'destroyException'])
        ->whereNumber('groupDefaultScheduleException')
        ->name('group-default-schedules.exceptions.destroy');
});

Route::middleware(['auth', 'permission:manage-learning-sessions,manage-learning-attendance'])->group(function () {
    Route::get('/learning-sessions/{learningSession}/edit', [LearningSessionController::class, 'edit'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.edit');
    Route::put('/learning-sessions/{learningSession}', [LearningSessionController::class, 'update'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.update');
});

Route::middleware(['auth', 'permission:view-learning-attendance,manage-learning-attendance'])->group(function () {
    Route::get('/session-attendances', [SessionAttendanceController::class, 'index'])
        ->name('session-attendances.index');
    Route::get('/session-attendances/export', [SessionAttendanceController::class, 'export'])
        ->name('session-attendances.export');
});

Route::middleware(['auth', 'permission:manage-learning-attendance'])->group(function () {
    Route::get('/learning-sessions/today', [LearningSessionController::class, 'today'])
        ->name('learning-sessions.today');
    Route::put('/learning-sessions/{learningSession}/journal', [LearningJournalController::class, 'update'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.journal.update');
    Route::post('/session-attendances/import', [SessionAttendanceController::class, 'import'])
        ->name('session-attendances.import');
    Route::get('/learning-sessions/{learningSession}/attendance', [SessionAttendanceController::class, 'sheet'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.attendance.edit');
    Route::put('/learning-sessions/{learningSession}/attendance', [SessionAttendanceController::class, 'saveSheet'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.attendance.update');
    Route::post('/learning-sessions/{learningSession}/attendance/scan', [SessionAttendanceScanController::class, 'store'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.attendance.scan');
    Route::get('/learning-sessions/{learningSession}/attendance/faces', [SessionAttendanceScanController::class, 'faces'])
        ->whereNumber('learningSession')
        ->name('learning-sessions.attendance.faces');
    Route::get('/learning-sessions/{learningSession}/attendance/faces/{generus}/photo', [SessionAttendanceScanController::class, 'photo'])
        ->whereNumber(['learningSession', 'generus'])
        ->name('learning-sessions.attendance.photo');
    Route::post('/session-attendances', [SessionAttendanceController::class, 'store'])
        ->name('session-attendances.store');
    Route::get('/session-attendances/{sessionAttendance}/edit', [SessionAttendanceController::class, 'edit'])
        ->whereNumber('sessionAttendance')
        ->name('session-attendances.edit');
    Route::put('/session-attendances/{sessionAttendance}', [SessionAttendanceController::class, 'update'])
        ->whereNumber('sessionAttendance')
        ->name('session-attendances.update');
    Route::delete('/session-attendances/{sessionAttendance}', [SessionAttendanceController::class, 'destroy'])
        ->whereNumber('sessionAttendance')
        ->name('session-attendances.destroy');
});

Route::middleware(['auth', 'permission:view-evaluations,manage-evaluations'])->group(function () {
    Route::get('/evaluations', [EvaluationController::class, 'index'])
        ->name('evaluations.index');
    Route::get('/evaluations/export', [EvaluationController::class, 'export'])
        ->name('evaluations.export');
    Route::get('/evaluation-scores', [EvaluationScoreController::class, 'index'])
        ->name('evaluation-scores.index');
    Route::get('/evaluation-scores/export', [EvaluationScoreController::class, 'export'])
        ->name('evaluation-scores.export');
});

Route::middleware(['auth', 'permission:manage-evaluations'])->group(function () {
    Route::post('/evaluations', [EvaluationController::class, 'store'])
        ->name('evaluations.store');
    Route::post('/evaluations/import', [EvaluationController::class, 'import'])
        ->name('evaluations.import');
    Route::post('/evaluation-scores', [EvaluationScoreController::class, 'store'])
        ->name('evaluation-scores.store');
    Route::post('/evaluation-scores/import', [EvaluationScoreController::class, 'import'])
        ->name('evaluation-scores.import');
    Route::get('/evaluation-scores/{evaluationScore}/edit', [EvaluationScoreController::class, 'edit'])
        ->whereNumber('evaluationScore')
        ->name('evaluation-scores.edit');
    Route::put('/evaluation-scores/{evaluationScore}', [EvaluationScoreController::class, 'update'])
        ->whereNumber('evaluationScore')
        ->name('evaluation-scores.update');
    Route::delete('/evaluation-scores/{evaluationScore}', [EvaluationScoreController::class, 'destroy'])
        ->whereNumber('evaluationScore')
        ->name('evaluation-scores.destroy');
});

Route::middleware(['auth', 'permission:view-ujian,manage-ujian'])->group(function () {
    Route::get('/kontrol/bacaan-harian', [ReadingRecordController::class, 'index'])
        ->name('reading-records.index');
    Route::get('/kontrol/bacaan-harian/{generus}/cetak', [ReadingRecordController::class, 'print'])
        ->whereNumber('generus')
        ->name('reading-records.print');
    Route::get('/kontrol/bacaan', [KontrolController::class, 'batch'])
        ->defaults('category', 'bacaan')
        ->name('kontrol.bacaan');
    Route::get('/kontrol/hafalan', [KontrolController::class, 'batch'])
        ->defaults('category', 'hafalan')
        ->name('kontrol.hafalan');
    Route::get('/kontrol/menulis', [KontrolController::class, 'batch'])
        ->defaults('category', 'menulis')
        ->name('kontrol.menulis');
    Route::get('/kontrol/praktik-ibadah', [KontrolController::class, 'batch'])
        ->defaults('category', 'praktik-ibadah')
        ->name('kontrol.praktik-ibadah');
    Route::get('/kontrol/akhlaq', [KontrolController::class, 'batch'])
        ->defaults('category', 'akhlaq')
        ->name('kontrol.akhlaq');
    Route::get('/kontrol/kemandirian', [KontrolController::class, 'batch'])
        ->defaults('category', 'kemandirian')
        ->name('kontrol.kemandirian');
});

Route::middleware(['auth', 'permission:manage-ujian'])->group(function () {
    Route::post('/kontrol/bacaan-harian/{generus}', [ReadingRecordController::class, 'store'])
        ->whereNumber('generus')
        ->name('reading-records.store');
    Route::put('/kontrol/bacaan-harian/catatan/{readingRecord}', [ReadingRecordController::class, 'update'])
        ->whereNumber('readingRecord')
        ->name('reading-records.update');
    Route::delete('/kontrol/bacaan-harian/catatan/{readingRecord}', [ReadingRecordController::class, 'destroy'])
        ->whereNumber('readingRecord')
        ->name('reading-records.destroy');
    Route::post('/kontrol/bacaan', [KontrolController::class, 'saveBatch'])
        ->defaults('category', 'bacaan')
        ->name('kontrol.bacaan.save');
    Route::post('/kontrol/hafalan', [KontrolController::class, 'saveBatch'])
        ->defaults('category', 'hafalan')
        ->name('kontrol.hafalan.save');
    Route::post('/kontrol/menulis', [KontrolController::class, 'saveBatch'])
        ->defaults('category', 'menulis')
        ->name('kontrol.menulis.save');
    Route::post('/kontrol/praktik-ibadah', [KontrolController::class, 'saveBatch'])
        ->defaults('category', 'praktik-ibadah')
        ->name('kontrol.praktik-ibadah.save');
    Route::post('/kontrol/akhlaq', [KontrolController::class, 'saveBatch'])
        ->defaults('category', 'akhlaq')
        ->name('kontrol.akhlaq.save');
    Route::post('/kontrol/kemandirian', [KontrolController::class, 'saveBatch'])
        ->defaults('category', 'kemandirian')
        ->name('kontrol.kemandirian.save');
});

Route::middleware(['auth', 'permission:view-training,manage-training'])->group(function () {
    Route::get('/trainings', [TrainingController::class, 'index'])
        ->name('trainings.index');
    Route::get('/trainings/export', [TrainingController::class, 'export'])
        ->name('trainings.export');
});

Route::middleware(['auth', 'permission:manage-training'])->group(function () {
    Route::post('/trainings', [TrainingController::class, 'store'])
        ->name('trainings.store');
    Route::post('/trainings/import', [TrainingController::class, 'import'])
        ->name('trainings.import');
});

Route::middleware(['auth', 'permission:view-communication,manage-communication'])->group(function () {
    Route::get('/communications', [CommunicationController::class, 'index'])
        ->name('communications.index');
    Route::get('/communications/export', [CommunicationController::class, 'export'])
        ->name('communications.export');
});

Route::middleware(['auth', 'permission:manage-communication'])->group(function () {
    Route::post('/communications', [CommunicationController::class, 'store'])
        ->name('communications.store');
    Route::post('/communications/import', [CommunicationController::class, 'import'])
        ->name('communications.import');
});

Route::middleware(['auth', 'permission:view-munaqosah,manage-munaqosah'])->group(function () {
    Route::get('/munaqosahs', [MunaqosahController::class, 'index'])
        ->name('munaqosahs.index');
    Route::get('/munaqosahs/export', [MunaqosahController::class, 'export'])
        ->name('munaqosahs.export');
});

Route::middleware(['auth', 'permission:manage-munaqosah'])->group(function () {
    Route::get('/munaqosahs/batch', [MunaqosahController::class, 'batch'])
        ->name('munaqosahs.batch');
    Route::post('/munaqosahs/batch', [MunaqosahController::class, 'saveBatch'])
        ->name('munaqosahs.batch.save');
    Route::post('/munaqosahs', [MunaqosahController::class, 'store'])
        ->name('munaqosahs.store');
    Route::post('/munaqosahs/import', [MunaqosahController::class, 'import'])
        ->name('munaqosahs.import');
    Route::get('/munaqosahs/{munaqosah}/edit', [MunaqosahController::class, 'edit'])
        ->name('munaqosahs.edit');
    Route::put('/munaqosahs/{munaqosah}', [MunaqosahController::class, 'update'])
        ->name('munaqosahs.update');
    Route::delete('/munaqosahs/{munaqosah}', [MunaqosahController::class, 'destroy'])
        ->name('munaqosahs.destroy');
});

Route::middleware(['auth', 'permission:manage-munaqosah-schedule'])->group(function () {
    Route::get('/munaqosah-schedules', [MunaqosahScheduleController::class, 'index'])
        ->name('munaqosah-schedules.index');
    Route::post('/munaqosah-schedules', [MunaqosahScheduleController::class, 'store'])
        ->name('munaqosah-schedules.store');
    Route::delete('/munaqosah-schedules/{munaqosahSchedule}', [MunaqosahScheduleController::class, 'destroy'])
        ->name('munaqosah-schedules.destroy');
});

Route::middleware(['auth', 'permission:propose-munaqosah-acceleration,approve-munaqosah-acceleration'])->group(function () {
    Route::get('/munaqosah-acceleration-requests', [MunaqosahAccelerationRequestController::class, 'index'])
        ->name('munaqosah-acceleration-requests.index');
    Route::post('/munaqosah-acceleration-requests/{munaqosahAccelerationRequest}/result', [MunaqosahAccelerationRequestController::class, 'recordResult'])
        ->name('munaqosah-acceleration-requests.result');
});

Route::middleware(['auth', 'permission:propose-munaqosah-acceleration'])->group(function () {
    Route::post('/munaqosah-acceleration-requests', [MunaqosahAccelerationRequestController::class, 'store'])
        ->name('munaqosah-acceleration-requests.store');
});

Route::middleware(['auth', 'permission:approve-munaqosah-acceleration'])->group(function () {
    Route::post('/munaqosah-acceleration-requests/{munaqosahAccelerationRequest}/approve', [MunaqosahAccelerationRequestController::class, 'approve'])
        ->name('munaqosah-acceleration-requests.approve');
    Route::post('/munaqosah-acceleration-requests/{munaqosahAccelerationRequest}/reject', [MunaqosahAccelerationRequestController::class, 'reject'])
        ->name('munaqosah-acceleration-requests.reject');
});

Route::middleware(['auth', 'permission:view-ujian,manage-ujian'])->group(function () {
    Route::get('/ujians', [UjianController::class, 'index'])
        ->name('ujians.index');
    Route::get('/ujians/export', [UjianController::class, 'export'])
        ->name('ujians.export');
});

Route::middleware(['auth', 'permission:manage-ujian'])->group(function () {
    Route::get('/ujians/batch', [UjianController::class, 'batch'])
        ->name('ujians.batch');
    Route::post('/ujians/batch', [UjianController::class, 'saveBatch'])
        ->name('ujians.batch.save');
    Route::post('/ujians', [UjianController::class, 'store'])
        ->name('ujians.store');
    Route::post('/ujians/import', [UjianController::class, 'import'])
        ->name('ujians.import');
    Route::get('/ujians/{ujian}/edit', [UjianController::class, 'edit'])
        ->name('ujians.edit');
    Route::put('/ujians/{ujian}', [UjianController::class, 'update'])
        ->name('ujians.update');
    Route::delete('/ujians/{ujian}', [UjianController::class, 'destroy'])
        ->name('ujians.destroy');
});

Route::middleware(['auth', 'permission:view-report-cards,manage-report-cards'])->group(function () {
    Route::get('/report-cards', [ReportCardController::class, 'index'])
        ->name('report-cards.index');
    Route::get('/report-cards/export', [ReportCardController::class, 'export'])
        ->name('report-cards.export');
});

Route::middleware(['auth', 'permission:manage-report-cards'])->group(function () {
    Route::post('/report-cards', [ReportCardController::class, 'store'])
        ->name('report-cards.store');
    Route::get('/report-cards/{reportCard}/edit', [ReportCardController::class, 'edit'])
        ->whereNumber('reportCard')
        ->name('report-cards.edit');
    Route::put('/report-cards/{reportCard}', [ReportCardController::class, 'update'])
        ->whereNumber('reportCard')
        ->name('report-cards.update');
    Route::delete('/report-cards/{reportCard}', [ReportCardController::class, 'destroy'])
        ->whereNumber('reportCard')
        ->name('report-cards.destroy');
});

Route::middleware(['auth', 'permission:manage-report-card-publishing'])->group(function () {
    Route::get('/report-card-publications', [ReportCardPublicationController::class, 'index'])
        ->name('report-card-publications.index');
    Route::post('/report-card-publications', [ReportCardPublicationController::class, 'store'])
        ->name('report-card-publications.store');
});

Route::middleware(['auth', 'permission:confirm-report-card-publishing'])->group(function () {
    Route::get('/report-card-group-confirmations', [ReportCardGroupConfirmationController::class, 'index'])
        ->name('report-card-group-confirmations.index');
    Route::get('/report-card-group-confirmations/{reportCardGroupConfirmation}/edit', [ReportCardGroupConfirmationController::class, 'edit'])
        ->whereNumber('reportCardGroupConfirmation')
        ->name('report-card-group-confirmations.edit');
    Route::put('/report-card-group-confirmations/{reportCardGroupConfirmation}', [ReportCardGroupConfirmationController::class, 'update'])
        ->whereNumber('reportCardGroupConfirmation')
        ->name('report-card-group-confirmations.update');
});

Route::middleware(['auth', 'permission:view-follow-ups,manage-follow-ups'])->group(function () {
    Route::get('/follow-ups', [FollowUpController::class, 'index'])
        ->name('follow-ups.index');
    Route::get('/follow-ups/export', [FollowUpController::class, 'export'])
        ->name('follow-ups.export');
});

Route::middleware(['auth', 'permission:manage-follow-ups'])->group(function () {
    Route::post('/follow-ups', [FollowUpController::class, 'store'])
        ->name('follow-ups.store');
    Route::post('/follow-ups/import', [FollowUpController::class, 'import'])
        ->name('follow-ups.import');
});

Route::middleware(['auth', 'permission:view-progress-tracking,manage-progress-tracking'])->group(function () {
    Route::get('/progress-tracks', [ProgressTrackController::class, 'index'])
        ->name('progress-tracks.index');
    Route::get('/progress-tracks/export', [ProgressTrackController::class, 'export'])
        ->name('progress-tracks.export');
});

Route::middleware(['auth', 'permission:manage-progress-tracking'])->group(function () {
    Route::post('/progress-tracks', [ProgressTrackController::class, 'store'])
        ->name('progress-tracks.store');
    Route::put('/progress-tracks/{progress_track}', [ProgressTrackController::class, 'update'])
        ->name('progress-tracks.update');
    Route::delete('/progress-tracks/{progress_track}', [ProgressTrackController::class, 'destroy'])
        ->name('progress-tracks.destroy');
    Route::post('/progress-tracks/import', [ProgressTrackController::class, 'import'])
        ->name('progress-tracks.import');
});

Route::middleware(['auth', 'permission:view-milestones,manage-milestones'])->group(function () {
    Route::get('/milestones', [MilestoneController::class, 'index'])
        ->name('milestones.index');
    Route::get('/milestones/export', [MilestoneController::class, 'export'])
        ->name('milestones.export');
});

Route::middleware(['auth', 'permission:manage-milestones'])->group(function () {
    Route::post('/milestones', [MilestoneController::class, 'store'])
        ->name('milestones.store');
    Route::post('/milestones/import', [MilestoneController::class, 'import'])
        ->name('milestones.import');
});

Route::middleware(['auth', 'permission:view-annual-audit,manage-annual-audit'])->group(function () {
    Route::get('/annual-audits', [AnnualAuditController::class, 'index'])
        ->name('annual-audits.index');
    Route::get('/annual-audits/export', [AnnualAuditController::class, 'export'])
        ->name('annual-audits.export');
});

Route::middleware(['auth', 'permission:manage-annual-audit'])->group(function () {
    Route::post('/annual-audits', [AnnualAuditController::class, 'store'])
        ->name('annual-audits.store');
    Route::post('/annual-audits/import', [AnnualAuditController::class, 'import'])
        ->name('annual-audits.import');
});

Route::middleware(['auth', 'permission:view-organization-units,manage-organization-units'])->group(function () {
    Route::get('/organization-units', [OrganizationUnitController::class, 'index'])
        ->name('organization-units.index');
    Route::get('/organization-units/export', [OrganizationUnitController::class, 'export'])
        ->name('organization-units.export');
});

Route::middleware(['auth', 'permission:manage-organization-units'])->group(function () {
    Route::post('/organization-units', [OrganizationUnitController::class, 'store'])
        ->name('organization-units.store');
    Route::post('/organization-units/import', [OrganizationUnitController::class, 'import'])
        ->name('organization-units.import');
});

Route::middleware(['auth', 'permission:view-assignments,manage-assignments'])->group(function () {
    Route::get('/assignments', [AssignmentController::class, 'index'])
        ->name('assignments.index');
    Route::get('/assignments/export', [AssignmentController::class, 'export'])
        ->name('assignments.export');
});

Route::middleware(['auth', 'permission:manage-assignments'])->group(function () {
    Route::post('/assignments', [AssignmentController::class, 'store'])
        ->name('assignments.store');
    Route::post('/assignments/import', [AssignmentController::class, 'import'])
        ->name('assignments.import');
});

Route::middleware(['auth', 'permission:view-activity-schedules,manage-activity-schedules'])->group(function () {
    Route::get('/activity-schedules', [ActivityScheduleController::class, 'index'])
        ->name('activity-schedules.index');
    Route::get('/activity-schedules/export', [ActivityScheduleController::class, 'export'])
        ->name('activity-schedules.export');
});

Route::middleware(['auth', 'permission:manage-activity-schedules'])->group(function () {
    Route::post('/activity-schedules', [ActivityScheduleController::class, 'store'])
        ->name('activity-schedules.store');
    Route::post('/activity-schedules/import', [ActivityScheduleController::class, 'import'])
        ->name('activity-schedules.import');
    Route::put('/activity-schedules/{activitySchedule}', [ActivityScheduleController::class, 'update'])
        ->whereNumber('activitySchedule')
        ->name('activity-schedules.update');
    Route::delete('/activity-schedules/{activitySchedule}', [ActivityScheduleController::class, 'destroy'])
        ->whereNumber('activitySchedule')
        ->name('activity-schedules.destroy');
    Route::patch('/activity-schedules/{activitySchedule}/landing', [ActivityScheduleController::class, 'toggleLanding'])
        ->whereNumber('activitySchedule')
        ->name('activity-schedules.landing.toggle');
});

Route::middleware(['auth', 'permission:view-activity-executions,manage-activity-executions'])->group(function () {
    Route::get('/activity-executions', [ActivityExecutionController::class, 'index'])
        ->name('activity-executions.index');
    Route::get('/activity-executions/export', [ActivityExecutionController::class, 'export'])
        ->name('activity-executions.export');
});

Route::middleware(['auth', 'permission:manage-activity-executions'])->group(function () {
    Route::post('/activity-executions', [ActivityExecutionController::class, 'store'])
        ->name('activity-executions.store');
    Route::post('/activity-executions/import', [ActivityExecutionController::class, 'import'])
        ->name('activity-executions.import');
});

Route::middleware(['auth', 'permission:manage-my-students'])->group(function () {
    Route::get('/my-students', [TeacherStudentController::class, 'mine'])
        ->name('my-students.edit');
    Route::put('/my-students', [TeacherStudentController::class, 'updateMine'])
        ->name('my-students.update');
});

Route::middleware(['auth', 'permission:view-parent-communications,manage-parent-communications'])->group(function () {
    Route::get('/parent-communications', [ParentCommunicationController::class, 'index'])
        ->name('parent-communications.index');
    Route::get('/parent-communications/export', [ParentCommunicationController::class, 'export'])
        ->name('parent-communications.export');
});

Route::middleware(['auth', 'permission:manage-parent-communications'])->group(function () {
    Route::post('/parent-communications', [ParentCommunicationController::class, 'store'])
        ->name('parent-communications.store');
    Route::post('/parent-communications/import', [ParentCommunicationController::class, 'import'])
        ->name('parent-communications.import');
});

Route::middleware(['auth', 'permission:view-tasks,manage-tasks'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');
});

Route::middleware(['auth', 'permission:manage-tasks'])->group(function () {
    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])
        ->name('tasks.update');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
        ->name('tasks.update-status');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');
    Route::get('/tasks/recipients/{recipient}/photo', [TaskController::class, 'recipientPhoto'])
        ->name('tasks.recipient-photo');
    Route::get('/tasks/{task}/attachment', [TaskController::class, 'attachment'])
        ->name('tasks.attachment');
    Route::post('/notulen', [NotulenController::class, 'store'])
        ->name('notulen.store');
    Route::put('/notulen/{notulen}', [NotulenController::class, 'update'])
        ->name('notulen.update');
    Route::patch('/notulen/{notulen}/toggle', [NotulenController::class, 'toggle'])
        ->name('notulen.toggle');
    Route::delete('/notulen/{notulen}', [NotulenController::class, 'destroy'])
        ->name('notulen.destroy');
    Route::get('/musyawaroh', [MusyawarohController::class, 'index'])
        ->name('musyawaroh.index');
    Route::get('/musyawaroh/create', [MusyawarohController::class, 'create'])
        ->name('musyawaroh.create');
    Route::post('/musyawaroh', [MusyawarohController::class, 'store'])
        ->name('musyawaroh.store');
    Route::get('/musyawaroh/{musyawaroh}', [MusyawarohController::class, 'show'])
        ->name('musyawaroh.show');
    Route::patch('/musyawaroh/{musyawaroh}/reminder', [MusyawarohController::class, 'updateReminder'])
        ->name('musyawaroh.reminder.update');
    Route::patch('/musyawaroh/{musyawaroh}/attendance', [MusyawarohController::class, 'updateAttendance'])
        ->name('musyawaroh.attendance.update');
    Route::post('/musyawaroh/{musyawaroh}/attendees', [MusyawarohController::class, 'addAttendee'])
        ->name('musyawaroh.attendees.store');
    Route::delete('/musyawaroh/{musyawaroh}/attendees/{attendee}', [MusyawarohController::class, 'removeAttendee'])
        ->name('musyawaroh.attendees.destroy');
    Route::patch('/musyawaroh/{musyawaroh}/notulen/send', [MusyawarohController::class, 'sendNotulen'])
        ->name('musyawaroh.notulen.send');
});

Route::middleware(['auth', 'permission:manage-users,approve-registrations'])->group(function () {
    Route::get('/registrations/pending', [RegistrationApprovalController::class, 'index'])
        ->name('registrations.pending');
    Route::post('/registrations/{user}/approve', [RegistrationApprovalController::class, 'approve'])
        ->name('registrations.approve');
    Route::post('/registrations/{user}/reject', [RegistrationApprovalController::class, 'reject'])
        ->name('registrations.reject');
    Route::post('/registrations/{user}/roles/{role}/approve', [RegistrationApprovalController::class, 'approveRole'])
        ->name('registrations.roles.approve');
    Route::post('/registrations/{user}/roles/{role}/reject', [RegistrationApprovalController::class, 'rejectRole'])
        ->name('registrations.roles.reject');
});
