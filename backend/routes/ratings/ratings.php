<?php

use App\Http\Controllers\Admin\RatingController as AdminRatingController;
use App\Http\Controllers\Shared\ViewRatingsController;
use App\Http\Controllers\Tourist\RatingController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () { //* Admin
    Route::post('{rating_id}/delete', [AdminRatingController::class, 'deleteRating']);
});

Route::middleware(['auth:sanctum'])->group(function () { //* all roles
    Route::get('view-all-ratings/{trip_id}', [ViewRatingsController::class, 'viewTripRatings']);
    Route::get('ratings/{rating_id}/view', [ViewRatingsController::class, 'viewRating']);
});

Route::middleware(['auth:sanctum', 'can:deleteAccount'])->group(function () { //* Tourist
    Route::post('{trip_id}/rate', [RatingController::class, 'rateTrip']);
    Route::post('{trip_id}/rating/edit', [RatingController::class, 'editRate']);
});
