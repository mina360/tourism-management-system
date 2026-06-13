<?php

use App\Http\Controllers\Admin\TripController;
use App\Http\Controllers\Shared\ViewTripController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourGuider\ViewTripController as GuiderTripController;


Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () { //* Admin
    Route::post('/trips/create', [TripController::class, 'create']);
    Route::post('/trips/{trip_id}/edit', [TripController::class, 'edit']);
    Route::post('/trips/delete/{trip_id}', [TripController::class, 'delete']);
    Route::post('/trips/add-activities-to-trip/{trip_id}', [TripController::class, 'addActivityToTrip']);
    Route::post('/trips/remove-activity-from-trip/{trip_id}/{activity_id}', [TripController::class, 'removeActivityFromTrip']);

    Route::post('/trips/add-availability-to-trip/{trip_id}', [TripController::class, 'addAvailabilityToTrip']);
    Route::post('/trips/edit-availability-in-trip/{trip_id}/{availability_id}', [TripController::class, 'editAvailabilityInTrip']);
    Route::post('/trips/remove-availability-from-trip/{trip_id}/{availability_id}', [TripController::class, 'removeAvailabilityFromTrip']);

    Route::get('{guider_id}/view-assigned-trips', [TripController::class, 'viewAssignedTrips']);
    Route::post('{guider_id}/assign-new-trip/{trip_id}', [TripController::class, 'assignNewTrip']);
    Route::post('{guider_id}/remove-trip/{trip_id}', [TripController::class, 'removeTrip']);
});

Route::middleware(['auth:sanctum'])->group(function () { //* all roles
    Route::get('/trips/all-trips', [ViewTripController::class, 'viewAllTrips']);
    Route::get('/trips/trip-details/{trip_id}', [ViewTripController::class, 'viewTripDetails']);
    Route::get('/trips/view-trip-activities/{trip_id}', [ViewTripController::class, 'viewTripActivities']);

    Route::get('/trips/view-trip-availabilities/{trip_id}', [ViewTripController::class, 'viewTripAvailabilities']);
});

Route::middleware(['auth:sanctum', 'can:viewMyTrips'])->prefix('tour-guider')->group(function () { //* tour guider
    Route::get('/trips', [GuiderTripController::class, 'allTrips']);
    Route::get('/my-trips', [GuiderTripController::class, 'myAssignedTrips']);
    Route::get('/trip-history', [GuiderTripController::class, 'myTripHistory']);
    Route::get('/trip/{trip_id}', [GuiderTripController::class, 'viewTrip']);
});
