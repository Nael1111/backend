<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\WorkingHourController;
use App\Http\Controllers\JustificationSessionController;
use App\Http\Controllers\DelayJustificationController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\BiometricController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Biometric routes (for ESP32)
Route::post('/biometric/attendance', [BiometricController::class, 'recordAttendance']);
Route::post('/biometric/verify', [BiometricController::class, 'verifyFingerprint']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::post('/employees', [EmployeeController::class, 'store']);
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/employees/{id}', [EmployeeController::class, 'show']);
        Route::put('/employees/{id}', [EmployeeController::class, 'update']);
        
        Route::get('/attendances', [AttendanceController::class, 'index']);
        Route::post('/attendances', [AttendanceController::class, 'store']);
        
        Route::post('/working-hours', [WorkingHourController::class, 'store']);
        Route::get('/working-hours', [WorkingHourController::class, 'index']);
        Route::get('/working-hours/current', [WorkingHourController::class, 'current']);
        
        Route::post('/justification-sessions/open', [JustificationSessionController::class, 'open']);
        Route::post('/justification-sessions/{id}/close', [JustificationSessionController::class, 'close']);
        Route::get('/justification-sessions', [JustificationSessionController::class, 'index']);
        
        Route::get('/justifications', [DelayJustificationController::class, 'index']);
        Route::post('/justifications/{id}/validate', [DelayJustificationController::class, 'validate']);
        
        Route::get('/statistics/global', [StatisticsController::class, 'global']);
        Route::get('/statistics/employee/{id}', [StatisticsController::class, 'employee']);
    });
    
    // Employee routes
    Route::middleware('role:employee')->group(function () {
        Route::get('/my-attendance', [AttendanceController::class, 'myAttendance']);
        Route::get('/my-delays', [AttendanceController::class, 'myDelays']);
        Route::post('/justifications', [DelayJustificationController::class, 'store']);
        Route::get('/my-justifications', [DelayJustificationController::class, 'myJustifications']);
    });
    
    // Shared routes
    Route::get('/justification-sessions/active', [JustificationSessionController::class, 'active']);
});
