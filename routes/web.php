<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Backend\{ExamController,DashboardController, SchoolController, StateController, CityController, SubjectController, ClassController, SectionController, SessionController, InstallmentController, FeesTypeController, PermissionController};
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
 * |--------------------------------------------------------------------------
 * | Web Routes
 * |--------------------------------------------------------------------------
 * |
 * | Here is where you can register web routes for your application. These
 * | routes are loaded by the RouteServiceProvider and all of them will
 * | be assigned to the "web" middleware group. Make something great!
 * |
 */

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');

    return response()->json([
        'status' => true,
        'message' => 'Cache cleared successfully'
    ]);
});

Route::get('/clear-temp-sy', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    // Artisan::call('config:cache');
    Artisan::call('optimize:clear');

    Artisan::call('view:clear');
    return 'Cleared!';
});

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// });

Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {

    Route::get('/login-as/{id}', [AuthenticatedSessionController::class, 'loginAs'])->name('login.as');
    Route::get('/revert-login', [AuthenticatedSessionController::class, 'revertLogin'])->name('revert.login');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/student-stats', [DashboardController::class, 'studentStats'])->name('student.stats');
});

Route::prefix('admin')->middleware(['auth', 'verified','role:admin'])->group(function () {


    Route::resource('/state', StateController::class);
    Route::post('/update-state-status', [StateController::class, 'updateStatus'])->name('state.status');

    Route::resource('/subject', SubjectController::class);
    Route::post('/update-subject-status', [SubjectController::class, 'updateStatus'])->name('subject.status');
    Route::post('/subject/assign', [SubjectController::class, 'assign'])->name('subject.assign');
    Route::post('/class/get-subject-by-school', [SubjectController::class, 'subjectBySchool'])->name('subject.subject_by_school');

    Route::resource('/class', ClassController::class);
    Route::post('/update-class-status', [ClassController::class, 'updateStatus'])->name('class.status');
    Route::post('/class/assign', [ClassController::class, 'assign'])->name('class.assign');
    Route::post('/class/get-class-by-school', [ClassController::class, 'classBySchool'])->name('class.class_by_school');

    Route::resource('/section', SectionController::class);
    Route::post('/update-section-status', [SectionController::class, 'updateStatus'])->name('section.status');
    Route::post('/section/assign', [SectionController::class, 'assign'])->name('section.assign');
    Route::post('/section/get-section-by-school', [SectionController::class, 'sectionBySchool'])->name('section.section_by_school');
    Route::post('/section/get-school-by-class', [SectionController::class, 'schoolByClass'])->name('section.schoolByClass');

    Route::resource('/session', SessionController::class);
    Route::post('/update-session-status', [SessionController::class, 'updateStatus'])->name('session.status');
    Route::put('/session/assign/{id}', [SessionController::class, 'assign'])->name('session.assign');

    Route::resource('/city', CityController::class);
    Route::post('/update-city-status', [CityController::class, 'updateStatus'])->name('city.status');

    Route::resource('/school', SchoolController::class)->only(['create', 'edit', 'show', 'index', 'store', 'destroy']);
    Route::post('/school/update/{id}', [SchoolController::class, 'update'])->name('school.update');
    Route::get('/school/{id}/permission', [SchoolController::class, 'permission_get'])->name('school.permission_get');
    Route::post('/school/import', [SchoolController::class, 'import'])->name('school.import');
    Route::post('/update-school-status', [SchoolController::class, 'updateStatus'])->name('school.status');
    Route::post('/school/permission/{school}', [SchoolController::class, 'permission'])->name('school.permission');
    Route::post('/school/{id}', [SchoolController::class,'delete'])->name('school.delete');

    Route::post('/get-city', [CityController::class, 'getcity'])->name('backend.getcity');

    Route::resource('/installment', InstallmentController::class);
    Route::post('/update-installment-status', [InstallmentController::class, 'updateStatus'])->name('installment.status');
    Route::post('/installment/assign', [InstallmentController::class, 'assign'])->name('installment.assign');
    Route::post('/installment/get-installment-by-school', [InstallmentController::class, 'installmentBySchool'])->name('installment.installment_by_school');

    Route::resource('/feestype', FeesTypeController::class);
    Route::post('/update-feestype-status', [FeesTypeController::class, 'updateStatus'])->name('feestype.status');
    Route::post('/feestype/assign', [FeesTypeController::class, 'assign'])->name('feestype.assign');
    Route::post('/feestype/get-feestype-by-school', [FeesTypeController::class, 'FeesTypeBySchool'])->name('feestype.feestype_by_school');

    Route::resource('/exam', ExamController::class);
    Route::prefix('exam')->name('exam.')->controller(ExamController::class)->group(function () {
                Route::post('/update-exam-status','updateStatus')->name('status');
                Route::post('/assign','assign')->name('assign');
                Route::post('/get-exam-by-school','FeesTypeBySchool')->name('exam_by_school');
    });

    Route::resource('/permission', PermissionController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/school.php';
