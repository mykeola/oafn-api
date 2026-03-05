<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Controllers\AdminDashboardController;
use Modules\Admin\Controllers\AdminAuthController;
use Modules\Admin\Controllers\AdminMessageController;
use Modules\Admin\Middleware\RequireAdminInstance;

Route::prefix('')->group(function () {
    // Public Admin Route
    Route::post('/login', [AdminAuthController::class, 'login']);

    // Protected Admin Routes
    Route::middleware(['auth:sanctum', RequireAdminInstance::class])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::get('/dashboard-stats', [AdminDashboardController::class, 'getStats']);

        Route::get('/messages', [AdminMessageController::class, 'index']);
        Route::patch('/messages/{id}/read', [AdminMessageController::class, 'markAsRead']);
        Route::delete('/messages/{id}', [AdminMessageController::class, 'destroy']);
        Route::post('/add-admin', [AdminAuthController::class, 'addAdmin']);

        // Manage Members
        Route::get('/members', [\Modules\Admin\Controllers\AdminMemberController::class, 'index']);
        Route::patch('/members/{id}/toggle-status', [\Modules\Admin\Controllers\AdminMemberController::class, 'toggleStatus']);
        Route::delete('/members/{id}', [\Modules\Admin\Controllers\AdminMemberController::class, 'destroy']);
    });
});