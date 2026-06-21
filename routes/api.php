<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\DashboardController; // Import Controller Dashboard
use Illuminate\Support\Facades\Route;

// Endpoint Publik
Route::post('/login', [AuthController::class, 'login']);

// Endpoint Terproteksi
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Route CRUD Lessons (Guru & Murid)
    Route::get('/lessons', [LessonController::class, 'index']);
    Route::post('/lessons', [LessonController::class, 'store']);
    Route::get('/lessons/{id}', [LessonController::class, 'show']);
    Route::put('/lessons/{id}', [LessonController::class, 'update']);
    Route::delete('/lessons/{id}', [LessonController::class, 'destroy']);

    // Route Latihan dan Riwayat (Murid)
    Route::post('/attempts', [AttemptController::class, 'store']);
    Route::get('/history', [AttemptController::class, 'index']);
    Route::get('/history/{lesson}', [AttemptController::class, 'showPerLesson']);

    // Route Dashboard Analytics (Guru)
    Route::get('/dashboard', [DashboardController::class, 'index']);
});