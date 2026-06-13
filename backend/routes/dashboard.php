<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::prefix('dashboard')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('/stats', [DashboardController::class, 'stats']);
    });
