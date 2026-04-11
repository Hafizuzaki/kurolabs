<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    DashboardController,
    MadingController,
    GaleriController,
    NoteController,
    PlannerController,
    AdminController,
    UserProfileController
};
use App\Http\Controllers\Api\PublicMadingController;
use App\Http\Controllers\Api\PublicGaleriController;
use App\Http\Controllers\Api\AdminContentController;
use App\Http\Controllers\Api\UserContentController;

// ===================================================
// PUBLIC ROUTES (no auth required)
// ===================================================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// Public viewer endpoints (published-only)
Route::prefix('public')->group(function () {
    Route::get('/mading/presence', [PublicMadingController::class, 'presenceList']);
    Route::post('/mading/presence', [PublicMadingController::class, 'presencePing']);
    Route::get('/mading',      [PublicMadingController::class, 'index']);
    Route::get('/mading/{id}', [PublicMadingController::class, 'show']);
    Route::get('/galeri',      [PublicGaleriController::class, 'index']);
    Route::get('/galeri/{id}', [PublicGaleriController::class, 'show']);
});

// ===================================================
// AUTHENTICATED ROUTES (JWT required)
// ===================================================
Route::middleware('auth:api')->group(function () {

    // ── Auth ──────────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('/logout',  [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me',       [AuthController::class, 'me']);
    });

    // ── Profile (user & admin — own profile) ──────
    Route::prefix('profile')->group(function () {
        Route::get('/',           [UserProfileController::class, 'showOwnProfile']);
        Route::put('/',           [UserProfileController::class, 'updateOwnProfile']);
        Route::put('/password',   [UserProfileController::class, 'updatePassword']);
    });

    // ── Dashboard (all authenticated) ────────────
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // ── Mading (read: all | write: user,admin) ───
    Route::get('/mading',      [MadingController::class, 'index']);
    Route::get('/mading/{id}', [MadingController::class, 'show']);

    Route::middleware('role:user,admin')->group(function () {
        Route::post('/mading',       [MadingController::class, 'store']);
        Route::put('/mading/{id}',   [MadingController::class, 'update']);
        Route::delete('/mading/{id}',[MadingController::class, 'destroy']);
        
        // Canvas editor presence tracking
        Route::post('/mading/canvas-presence/ping', [MadingController::class, 'canvasPresencePing']);
        Route::get('/mading/canvas-presence/list',  [MadingController::class, 'canvasPresenceList']);
    });

    // ── Galeri (read: all | write: user,admin) ───
    Route::get('/galeri',      [GaleriController::class, 'index']);
    Route::get('/galeri/{id}', [GaleriController::class, 'show']);

    Route::middleware('role:user,admin')->group(function () {
        Route::post('/galeri',       [GaleriController::class, 'store']);
        Route::put('/galeri/{id}',   [GaleriController::class, 'update']);
        Route::delete('/galeri/{id}',[GaleriController::class, 'destroy']);
    });

    // ── Notes (user & admin only — private) ──────
    Route::middleware('role:user,admin')->group(function () {
        Route::get('/notes',         [NoteController::class, 'index']);
        Route::get('/notes/{id}',    [NoteController::class, 'show']);
        Route::post('/notes',        [NoteController::class, 'store']);
        Route::put('/notes/{id}',    [NoteController::class, 'update']);
        Route::delete('/notes/{id}', [NoteController::class, 'destroy']);
    });

        // ── User owned content endpoints (CRUD screens) ─────────
        Route::middleware('role:user,admin')->group(function () {
            Route::get('/user/mading',  [UserContentController::class, 'mading']);
            Route::get('/user/galeri',  [UserContentController::class, 'galeri']);
        });

    // ── Planner (user & admin only) ──────────────
    Route::middleware('role:user,admin')->group(function () {
        Route::get('/planners',         [PlannerController::class, 'index']);
        Route::get('/planners/{id}',    [PlannerController::class, 'show']);
        Route::post('/planners',        [PlannerController::class, 'store']);
        Route::put('/planners/{id}',    [PlannerController::class, 'update']);
        Route::delete('/planners/{id}', [PlannerController::class, 'destroy']);
    });

    // ===================================================
    // ADMIN-ONLY ROUTES
    // ===================================================
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Dashboard stats
        Route::get('/dashboard/stats', [DashboardController::class, 'adminStats']);

        // Content management (admin dashboard)
        Route::get('/mading',   [AdminContentController::class, 'mading']);
        Route::get('/galeri',   [AdminContentController::class, 'galeri']);
        Route::get('/notes',    [AdminContentController::class, 'notes']);
        Route::get('/planners', [AdminContentController::class, 'planners']);

        // User management
        Route::get('/users',               [AdminController::class, 'listUsers']);
        Route::put('/users/{id}/role',     [AdminController::class, 'updateRole']);
        Route::patch('/users/{id}/status', [AdminController::class, 'updateStatus']);
        Route::delete('/users/{id}',       [AdminController::class, 'deleteUser']);

        // User profile management (admin can edit any user)
        Route::get('/users/{id}/profile',  [UserProfileController::class, 'showUserProfile']);
        Route::put('/users/{id}/profile',  [UserProfileController::class, 'updateUserProfile']);

        // Roles
        Route::get('/roles', [AdminController::class, 'roles']);

        // Moderation
        Route::patch('/mading/{id}/status', [MadingController::class, 'moderate']);
        Route::patch('/galeri/{id}/status',  [GaleriController::class, 'moderate']);

        // Activity logs
        Route::get('/activity-logs', [AdminController::class, 'activityLogs']);
    });
});
