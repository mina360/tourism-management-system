<?php

use App\Http\Controllers\Admin\UsersController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Shared\ProfileController;
use App\Http\Controllers\TourGuider\ProfileController as TourGuiderProfileController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/view-my-profile', [ProfileController::class, 'viewMyProfile']);
    Route::post('/edit-my-profile', [ProfileController::class, 'editMyProfile']);

    Route::middleware(['can:viewMyTrips'])->prefix('tour-guider')->group(function () { //* Tour guider
        Route::get('/profile', [TourGuiderProfileController::class, 'view']);
        Route::post('/profile/edit', [TourGuiderProfileController::class, 'update']);
    });
});
