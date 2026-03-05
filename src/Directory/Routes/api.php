<?php

use Illuminate\Support\Facades\Route;
use Modules\Directory\Controllers\DirectoryController;

Route::prefix('')->group(function () {
    // Public directory listing
    Route::get('/', [DirectoryController::class, 'index']);
    
    // View a specific farm (contact info conditionally protected inside controller)
    Route::get('/{identifier}', [DirectoryController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me/profile', [DirectoryController::class, 'myProfile']);
        Route::put('/me/profile', [DirectoryController::class, 'updateProfile']);
    });
});