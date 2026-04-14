<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
 * |--------------------------------------------------------------------------
 * | API Routes
 * |--------------------------------------------------------------------------
 * |
 * | Here is where you can register API routes for your application. These
 * | routes are loaded by the RouteServiceProvider and all of them will
 * | be assigned to the "api" middleware group. Make something great!
 * |
 */
use App\Http\Controllers\Api\Teacher\AttendanceController;
use App\Http\Controllers\Api\Teacher\SubjectController;
use App\Http\Controllers\Api\Teacher\MasterController;
use App\Http\Controllers\Api\Teacher\SuvicharController;
use App\Http\Controllers\Api\Teacher\CircularController;
use App\Http\Controllers\Api\AuthController;

Route::match(['get','post'], 'add-child', [AuthController::class, 'addChild']);
Route::apiResource('suvichars', SuvicharController::class);
Route::post('suvichars/{id}', [SuvicharController::class,'delete']);
Route::apiResource('attendance', AttendanceController::class);

Route::prefix('attendance')
    ->controller(AttendanceController::class)
    ->group(function () {
        Route::post('/', 'index');
        Route::post('/create', 'store');
    });
Route::get('permission', [MasterController::class, 'teacherPermission']);
Route::get('class-master', [MasterController::class, 'classMaster']);
Route::post('assign-subject-to-teacher', [SubjectController::class, 'teacherAssign']);
Route::post('students/by-class', [AttendanceController::class, 'byClass']);
Route::post('student/class-wise', [AttendanceController::class, 'byClass']);
Route::get('subject-master', [MasterController::class, 'subjectMaster']);
Route::get('class-wise-subject-teacher-master', [MasterController::class, 'classWiseTeacherMaster']);
Route::post('homework/by-class', [SubjectController::class, 'classBySubject']);
Route::post('homework/create', [SubjectController::class, 'store']);

Route::post('attendence/report', [App\Http\Controllers\Api\Teacher\AttendanceReportController::class, 'index']);
Route::post('attendence/report/student-wise', [App\Http\Controllers\Api\Teacher\AttendanceReportController::class, 'studentWise']);
Route::post('attendence/report/date-wise', [App\Http\Controllers\Api\Teacher\AttendanceReportController::class, 'dateWise']);
Route::post('attendence/report/absent/day', [App\Http\Controllers\Api\Teacher\AttendanceReportController::class, 'dateWiseAbsent']);
Route::post('v1/attendence/report/absent/day', [App\Http\Controllers\Api\Teacher\AttendanceReportController::class, 'dateWiseAbsent_V1']);


Route::post('fee/report', [App\Http\Controllers\Api\Teacher\FeeReportController::class, 'index']);
Route::post('fee/report/student-wise', [App\Http\Controllers\Api\Teacher\FeeReportController::class, 'studentWise']);

Route::post('gallery/upload', [App\Http\Controllers\Api\Teacher\SchoolGalleryController::class, 'store']);
Route::get('gallery/list', [App\Http\Controllers\Api\Teacher\SchoolGalleryController::class, 'list']);
Route::get('gallery/delete', [App\Http\Controllers\Api\Teacher\SchoolGalleryController::class, 'deleteFile']);

// Route::post('timetable/save', [SubjectController::class, 'store']);
Route::get('exams/by-class',[App\Http\Controllers\Api\Teacher\ExamController::class,'examByClass']);
Route::post('exams-schedule/view',[App\Http\Controllers\Api\Teacher\ExamController::class,'examScheduleView']);
Route::post('exams-schedule/save',[App\Http\Controllers\Api\Teacher\ExamController::class,'saveExamSchedule']);
Route::get('subjects/by-class',[App\Http\Controllers\Api\Teacher\ExamController::class,'subjectByClass']);

Route::get('students/search',[App\Http\Controllers\Api\Teacher\StudentController::class,'findStudent']);
Route::get('students/details',[App\Http\Controllers\Api\Teacher\StudentController::class,'studentDetail']);
Route::post('students/by-section-class',[App\Http\Controllers\Api\Teacher\StudentController::class,'getStudentByClass']);

Route::post('marks/students',[App\Http\Controllers\Api\Teacher\ExamController::class,'studentsMark']);
Route::post('marks/save',[App\Http\Controllers\Api\Teacher\ExamController::class,'saveStudentsMark']);

Route::post('timetable/save',[App\Http\Controllers\Api\Teacher\TimetableController::class,'save']);
Route::post('timetable/{id}/update',[App\Http\Controllers\Api\Teacher\TimetableController::class,'update']);
Route::post('timetable/{id}/delete',[App\Http\Controllers\Api\Teacher\TimetableController::class,'delete']);
Route::post('timetable/list',[App\Http\Controllers\Api\Teacher\TimetableController::class,'index']);

Route::apiResource('event',App\Http\Controllers\Api\Teacher\EventController::class);
Route::post('event/{id}',[App\Http\Controllers\Api\Teacher\EventController::class,'delete']);
Route::post('event/{id}/update',[App\Http\Controllers\Api\Teacher\EventController::class,'update']);

Route::get('circular/masters', [CircularController::class, 'masters']);
Route::post('circular/filters', [CircularController::class, 'filters']);
Route::post('circular/create', [CircularController::class, 'store']);
Route::get('circular/list', [CircularController::class, 'index']);
Route::get('circular/by-teacher', [CircularController::class, 'circluarByTeacher']);

