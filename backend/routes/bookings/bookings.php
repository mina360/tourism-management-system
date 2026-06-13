<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tourist\BookingController;
use App\Http\Controllers\Tourist\PaymentController;
use App\Http\Controllers\Admin\BookingStatusController;
use App\Http\Controllers\Tourist\ViewBookingsController;
use App\Http\Controllers\Admin\ViewUserBookingsController;
use App\Http\Controllers\TourGuider\ViewBookingsController as GuiderBookingController;

Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () { //* Admin
    Route::get('user-bookings/{user_id}', ViewUserBookingsController::class);
    Route::get('bookings', [BookingController::class, 'viewBookings']);
    Route::get('{availability_id}/bookings', [BookingController::class, 'viewTripBookings']);
    
    Route::get('/availability/{availability_id}/bookings', [BookingStatusController::class, 'viewAvailabilityBookings']);

    Route::get('/bookings/{booking_id}/details', [BookingStatusController::class, 'viewBookingDetails']);

    Route::post('/bookings/{booking_id}/accept', [BookingStatusController::class, 'acceptBooking']);
    Route::post('/bookings/{booking_id}/reject', [BookingStatusController::class, 'rejectBooking']);
});

Route::middleware(['auth:sanctum', 'can:deleteAccount'])->prefix('bookings')->group(function () { //* Tourist
    Route::post('{trip_id}/book', [BookingController::class, 'createBooking']);
    Route::post('{booking_id}/extra-activities', [BookingController::class, 'selectExtraActivities']);
    Route::post('{booking_id}/flights-rooms', [BookingController::class, 'selectFlightsAndRooms']);
    Route::post('{booking_id}/participants', [BookingController::class, 'addParticipantsInfo']);
    Route::get('my-bookings', [ViewBookingsController::class, 'viewMyBookings']);

    Route::post('/complete-booking', [BookingController::class, 'completeBooking']);
});

Route::middleware(['auth:sanctum', 'can:viewMyTrips'])->prefix('guider')->group(function () { //* Tour Guider
    Route::get('trips/{trip_id}/bookings', [GuiderBookingController::class, 'viewTripBookings']);
    Route::get('bookings/{booking_id}/participants', [GuiderBookingController::class, 'viewBookingParticipants']);
});


Route::middleware(['auth:sanctum', 'can:deleteAccount'])->group(function () {
    // Process payment for a specific booking
    Route::post('/bookings/{booking_id}/pay', [PaymentController::class, 'processPayment'])
        ->name('tourist.bookings.pay');

    // Refund a booking
    Route::post('/bookings/{booking_id}/refund', [PaymentController::class, 'refundBooking'])
        ->name('tourist.bookings.refund');
});
