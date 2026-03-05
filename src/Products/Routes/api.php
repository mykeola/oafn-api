<?php

use Illuminate\Support\Facades\Route;
use Modules\Products\Controllers\ProductController;

Route::prefix('')->group(function () {
    // Public directory listing and dual ID/Slug lookup
    Route::get('/', [ProductController::class, 'index']);
    
    // Protected route: Farmers/Processors adding their inventory
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [ProductController::class, 'myProducts']);
        Route::post('/', [ProductController::class, 'store']);
    });

    Route::get('/{identifier}', [ProductController::class, 'show']);
});