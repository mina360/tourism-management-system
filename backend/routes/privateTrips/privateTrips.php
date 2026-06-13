<?php

use App\Http\Controllers\Admin\PrivateTripsController as AdminPrivateTripsController;
use App\Http\Controllers\TourGuider\PrivateTripsController as TourGuiderPrivateTripsController;
use App\Http\Controllers\Tourist\PrivateTripsController as TouristPrivateTripsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'can:create.users'])->prefix('admin')->group(function () { // * Admin

    // Get all pending requests
    Route::get('/private-trip-requests', [AdminPrivateTripsController::class, 'getPrivateTripRequests']);
    Route::get('/private-trip-request-details/{id}', [AdminPrivateTripsController::class, 'getPrivateTripRequestDetails']);
    Route::get('/private-trip-requests-card', [AdminPrivateTripsController::class, 'getPrivateTripRequestsCard']);

    // Accept request
    Route::post('/private-trip-requests/{id}/accept', [AdminPrivateTripsController::class, 'acceptRequest']);

    // Reject request
    Route::post('/private-trip-requests/{id}/reject', [AdminPrivateTripsController::class, 'rejectRequest']);
});

Route::middleware(['auth:sanctum', 'can:deleteAccount'])->prefix('tourist')->group(function () { // * Tourist

    // Create request
    Route::post('/private-trip-requests/create-request', [TouristPrivateTripsController::class, 'createPrivateTripRequest']);

    // Update request
    Route::put('/private-trip-requests/{id}', [TouristPrivateTripsController::class, 'updatePrivateTripRequest']);

    // Get all requests
    Route::get('/private-trip-requests', [TouristPrivateTripsController::class, 'getAllRequests']);

    // Get refined trips
    Route::get('/private-trips/refined', [TouristPrivateTripsController::class, 'getRefinedTrips']);

    // Accept refined trip
    Route::post('/private-trips/{id}/accept', [TouristPrivateTripsController::class, 'acceptRefinedTrip']);

    // Reject refined trip
    Route::post('/private-trips/{id}/reject', [TouristPrivateTripsController::class, 'rejectRefinedTrip']);
});

Route::middleware(['auth:sanctum', 'can:viewMyTrips'])->prefix('guider')->group(function () { // * Tour Guider

    Route::get('/private-trips', [TourGuiderPrivateTripsController::class, 'getTripsForGuider']);
});
