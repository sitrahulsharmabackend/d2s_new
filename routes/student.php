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
use App\Http\Controllers\Api\Students\AttendanceController;
use App\Http\Controllers\Api\Students\ExamController;
use App\Http\Controllers\Api\Students\FeesController;
use App\Http\Controllers\Api\Students\HomeworkController;
use App\Http\Controllers\Api\Students\SchoolInfoController;
use App\Http\Controllers\Api\Students\SubjectController;
use App\Http\Controllers\Api\Students\TeacherController;
use App\Http\Controllers\Api\Students\CircularController;
use App\Http\Controllers\Api\AuthController;

Route::match(['get','post'], 'add-child', [AuthController::class, 'addChild']);
Route::post('remove-child', [AuthController::class, 'removeChild']);
Route::get('circular/list', [CircularController::class, 'index']);
Route::get('payment-info', [FeesController::class, 'paymentInfo']);
Route::post('profile-update', [AuthController::class, 'update']);
Route::get('homework', [HomeworkController::class, 'index']);
Route::get('homework-master', [HomeworkController::class, 'masters']);

Route::get('exams', [ExamController::class, 'index']);
Route::get('exam-master', [ExamController::class, 'masters']);
Route::get('exam-result-by-id', [ExamController::class, 'resultById']);
Route::get('exam-result-by-id', [ExamController::class, 'resultById']);
Route::get('exam-performance-subject-wise', [ExamController::class, 'getSubjectWisePerformance']);
Route::get('exam-performance-exam-wise', [ExamController::class, 'getExamWisePerformance']);

Route::get('attendance/list', [AttendanceController::class, 'index']);
Route::get('attendance/masters', [AttendanceController::class, 'masters']);
Route::get('subjects', [SubjectController::class, 'index']);
Route::get('teacher/subject', [TeacherController::class, 'index']);
Route::get('fees-info', [FeesController::class, 'index']);
Route::post('collect-fees', [FeesController::class, 'collectFees']);
Route::get('school-info', [SchoolInfoController::class, 'getSchoolInfo']);

Route::post('gallery/upload', [App\Http\Controllers\Api\Students\SchoolGalleryController::class, 'store']);
Route::get('gallery/list', [App\Http\Controllers\Api\Students\SchoolGalleryController::class, 'list']);
Route::get('gallery/delete', [App\Http\Controllers\Api\Students\SchoolGalleryController::class, 'deleteFile']);
Route::get('timetable/list', [App\Http\Controllers\Api\Students\TimetableController::class, 'index']);

Route::get('event-and-holiday',[App\Http\Controllers\Api\Students\EventController::class,'index']);
