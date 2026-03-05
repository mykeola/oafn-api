<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Controllers\ContactController;

// POST /api/v1/contact
Route::post('/', [ContactController::class, 'submit']);