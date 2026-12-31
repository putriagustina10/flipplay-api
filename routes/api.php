<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentController;
use Illuminate\Support\Facades\Route;

// Auth Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public Content Routes
Route::get('/contents', [ContentController::class, 'index']);
Route::get('/contents/{content}', [ContentController::class, 'show']);

// Protected Routes (Wajib membawa Token JWT)
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Creator-Only Routes (RBAC)
    Route::middleware('role:creator')->group(function () {
        Route::post('/contents', [ContentController::class, 'store']);
        Route::put('/contents/{content}', [ContentController::class, 'update']);
        Route::delete('/contents/{content}', [ContentController::class, 'destroy']);
    });
});