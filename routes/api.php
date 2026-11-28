<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AiPlannerController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\SafetyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth Routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Public Discovery Routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{slug}', [CategoryController::class, 'show']);

    Route::get('/places', [PlaceController::class, 'index']);
    Route::get('/places/neighborhoods', [PlaceController::class, 'getNeighborhoods']);
    Route::get('/places/{slug}', [PlaceController::class, 'show']);

    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{slug}', [EventController::class, 'show']);
    Route::post('/events/{id}/rsvp', [EventController::class, 'rsvp']);

    Route::get('/plans', [PlanController::class, 'index']);
    Route::get('/plans/{id}', [PlanController::class, 'show']);

    Route::get('/safety/guidelines', [SafetyController::class, 'guidelines']);
    Route::post('/ai/plan', [AiPlannerController::class, 'generate']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth / User Profile
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
        Route::post('/auth/onboarding', [AuthController::class, 'onboarding']);

        // Social Plans Actions
        Route::post('/plans', [PlanController::class, 'store']);
        Route::post('/plans/{id}/join', [PlanController::class, 'join']);
        Route::post('/plans/{id}/requests/{participantId}', [PlanController::class, 'respondRequest']);
        Route::post('/plans/{id}/leave', [PlanController::class, 'cancelParticipation']);

        // Saved Collections
        Route::get('/collections', [CollectionController::class, 'index']);
        Route::get('/collections/{id}', [CollectionController::class, 'show']);
        Route::post('/collections', [CollectionController::class, 'store']);
        Route::post('/collections/toggle-item', [CollectionController::class, 'toggleItem']);
        Route::get('/collections/check-saved', [CollectionController::class, 'checkSaved']);

        // Reviews
        Route::post('/reviews', [ReviewController::class, 'store']);

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);

        // Trust & Safety
        Route::post('/safety/report', [SafetyController::class, 'report']);
        Route::post('/safety/block', [SafetyController::class, 'blockUser']);
        Route::post('/safety/unblock/{id}', [SafetyController::class, 'unblockUser']);

        // Admin Management
        Route::prefix('admin')->group(function () {
            Route::get('/stats', [AdminController::class, 'stats']);
            Route::get('/reports', [AdminController::class, 'reports']);
            Route::post('/reports/{id}', [AdminController::class, 'updateReport']);
            Route::get('/users', [AdminController::class, 'users']);
            Route::post('/users/{id}/toggle-suspend', [AdminController::class, 'toggleUserSuspension']);
            Route::post('/places', [AdminController::class, 'savePlace']);
            Route::put('/places/{id}', [AdminController::class, 'savePlace']);
            Route::delete('/places/{id}', [AdminController::class, 'deletePlace']);
        });
    });
});
