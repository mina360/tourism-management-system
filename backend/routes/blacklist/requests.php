<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourGuider\BlacklistRequestController as GuiderBlacklistRequestController;
use App\Http\Controllers\Admin\BlacklistRequestController as AdminBlacklistRequestController;

Route::prefix('tour-guider/blacklist-requests')->middleware(['auth:sanctum', 'can:viewMyTrips'])->group(function () { //* Tour Guider
    Route::get('/viewAll', [GuiderBlacklistRequestController::class, 'viewAll']);
    Route::post('/add', [GuiderBlacklistRequestController::class, 'add']);
    Route::get('{id}/show', [GuiderBlacklistRequestController::class, 'show']);
});

Route::prefix('blacklist-requests')->middleware(['auth:sanctum', 'can:create.users'])->group(function () { //* Admin
    Route::get('/viewAll', [AdminBlacklistRequestController::class, 'viewAll']);
    Route::get('{id}/show', [AdminBlacklistRequestController::class, 'show']);
    Route::put('request/{id}/change-status', [AdminBlacklistRequestController::class, 'updateStatus']);
    Route::put('request/{id}/remove-block', [AdminBlacklistRequestController::class, 'removeBlock']);
});
