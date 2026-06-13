<?php

use App\Http\Controllers\Admin\OffersController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () { //* Admin
    Route::prefix('offers')->group(function () {
        Route::get('/view-all-offers', [OffersController::class, 'viewAllOffers']);
        Route::get('/trip/{trip_id}', [OffersController::class, 'viewTripOffers']);
        Route::get('/{offer_id}/view', [OffersController::class, 'viewTripOffer']);

        Route::post('/trip/{trip_id}/add-offer', [OffersController::class, 'addOfferToTrip']);
        Route::put('/{offer_id}/edit-offer', [OffersController::class, 'editOffer']);
    Route::delete('/{offer_id}/delete-offer', [OffersController::class, 'deleteOffer']);
    });
});
