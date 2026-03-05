<?php

use Illuminate\Support\Facades\Route;
use Modules\Events\Controllers\EventController;

Route::prefix('')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    
    Route::post('/', [EventController::class, 'store']);
    
    // The {identifier} wildcard catches both /api/v1/events/1 and /api/v1/events/annual-summit
    Route::get('/{identifier}', [EventController::class, 'show']); 
    Route::post('/{eventId}/speakers', [EventController::class, 'addSpeaker']);

});