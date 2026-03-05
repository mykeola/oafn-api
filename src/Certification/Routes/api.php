<?php

use Illuminate\Support\Facades\Route;
use Modules\Certification\Controllers\PgsController;

Route::get('/public-profiles', [PgsController::class, 'publicProfiles']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/eligible-farmers', [PgsController::class, 'getEligibleFarmers']);
    // Submit a new PGS Assessment
    Route::post('/assessments', [PgsController::class, 'store']);
});