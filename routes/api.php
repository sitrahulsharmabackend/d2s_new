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
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Students\SchoolInfoController;

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('profile', [AuthController::class, 'index']);
    Route::get('logout', [AuthController::class, 'logout']);

    Route::middleware('student.api')->group(function () {
        Route::get('notification', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
        Route::get('update-notification-status', [\App\Http\Controllers\Api\NotificationController::class, 'updateNotificationStatus']);
        Route::get('notification-v1', [\App\Http\Controllers\Api\NotificationController::class, 'forNotificationList']);
        require __DIR__ . '/student.php';
    });

    Route::middleware('teacher.api')->group(function () {
        Route::prefix('teachers')->group(function () {
        Route::get('notification', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
        Route::get('update-notification-status', [\App\Http\Controllers\Api\NotificationController::class, 'updateNotificationStatus']);
        Route::get('notification-v1', [\App\Http\Controllers\Api\NotificationController::class, 'forNotificationList']);
            Route::get('school-info', [SchoolInfoController::class, 'getSchoolInfo']);
            require __DIR__ . '/teacher.php';
        });
    });
});
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
