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

Route::apiResource('suvichars', SuvicharController::class);
Route::apiResource('attendance', AttendanceController::class);

Route::prefix('attendance')
    ->controller(AttendanceController::class)
    ->group(function () {
        Route::post('/', 'index');
        Route::post('/create', 'store');
    });
Route::get('class-master', [MasterController::class, 'classMaster']);
Route::post('students/by-class', [AttendanceController::class, 'byClass']);
Route::get('subject-master', [MasterController::class, 'subjectMaster']);
Route::post('homework/by-class', [SubjectController::class, 'classBySubject']);
Route::post('homework/create', [SubjectController::class, 'store']);

// Route::post('timetable/save', [SubjectController::class, 'store']);
Route::get('exams/by-class',[App\Http\Controllers\Api\Teacher\ExamController::class,'examByClass']);
Route::get('subjects/by-class',[App\Http\Controllers\Api\Teacher\ExamController::class,'subjectByClass']);
Route::post('marks/students',[App\Http\Controllers\Api\Teacher\ExamController::class,'studentsMark']);
Route::post('marks/save',[App\Http\Controllers\Api\Teacher\ExamController::class,'saveStudentsMark']);

Route::get('circular/masters', [CircularController::class, 'masters']);
Route::post('circular/filters', [CircularController::class, 'filters']);
Route::post('circular/create', [CircularController::class, 'store']);
Route::get('circular/list', [CircularController::class, 'index']);

