<?php

use App\Http\Controllers\Tourist\FavoriteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'can:deleteAccount'])->group(function () { //* Tourist
    Route::post('/trips/add-to-favorite/{trip_id}', [FavoriteController::class, 'addTripToFav']);
    Route::post('/trips/remove-from-favorite/{trip_id}', [FavoriteController::class, 'removeTripFromFav']);
    Route::get('/trips/view-favorites', [FavoriteController::class, 'viewFavorites']);
});
