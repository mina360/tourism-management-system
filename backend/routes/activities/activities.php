<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Shared\ViewTripController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () { // * Admin

    Route::post('/activity/add-activity', [ActivityController::class, 'addActivity']);
    Route::post('/activity/{activity_id}/edit-activity', [ActivityController::class, 'editActivity']);
    Route::post('/activity/delete-activity', [ActivityController::class, 'deleteActivity']);
    // Route::post('/activity/add-availability/{activity_id}', [ActivityController::class, 'addAvailabilityToActivity']);
});

Route::middleware(['auth:sanctum'])->group(function () { // * All Roles
    // Route::get('/activity/get-activity-availabilities/{activity_id}', [ActivityController::class, 'getActivityAvailabilities']);
    // Route::post('/activity/book-activity/{activity_id}', [ActivityController::class, 'bookActivity']);

    Route::get('/activities/view-all', [ActivityController::class, 'viewAll']);
    Route::get('/activities/{activity_id}', [ViewTripController::class, 'viewActivity']);
});
