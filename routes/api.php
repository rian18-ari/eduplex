<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\TeacherApiController;
use App\Http\Controllers\Api\ParentApiController;

// Public Routes
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Student API
    Route::prefix('student')->group(function () {
        Route::get('/dashboard', [StudentApiController::class, 'dashboard']);
        Route::get('/materials', [StudentApiController::class, 'materials']);
        Route::get('/grades', [StudentApiController::class, 'grades']);
    });

    // Teacher API
    Route::prefix('teacher')->group(function () {
        Route::post('/grades', [TeacherApiController::class, 'inputGrades']);
        Route::post('/attendance', [TeacherApiController::class, 'inputAttendance']);
        Route::post('/materials', [TeacherApiController::class, 'createMaterial']);
    });

    // Parent API
    Route::prefix('parent')->group(function () {
        Route::get('/child/{studentId}/summary', [ParentApiController::class, 'childSummary']);
        Route::post('/message', [ParentApiController::class, 'sendMessage']);
    });
});
