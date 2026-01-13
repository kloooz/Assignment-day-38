<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\MovieController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\AuthController;

// Apply ForceJson to all API routes to ensure JSON responses on errors
Route::middleware('forceJson')->group(function () {

    // --- Authentication Routes (Public) ---
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // --- Protected Routes (require authenticated user via Sanctum) ---
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');

        // Movie management (Create, Update, Delete) - Protected
        Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');
        Route::put('/movies/{id}', [MovieController::class, 'update'])->name('movies.update');
        Route::delete('/movies/{id}', [MovieController::class, 'destroy'])->name('movies.destroy');

        // Category management (Create, Update, Delete) - Protected
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    // --- Public Routes (Read-only) ---
    // Movie endpoints
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/movies/{id}', [MovieController::class, 'show'])->name('movies.show');

    // Category endpoints
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

});

