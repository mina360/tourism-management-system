<?php

namespace App\Http\Controllers\TourGuider;

use App\Models\Trip;
use App\Models\User;
use App\Models\Booking;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ViewBookingsController extends Controller
{
    public function viewTripBookings($trip_id)
    {
        $guider = Auth::user();

        $trip = Trip::where('id', $trip_id)->where('guider_id', $guider->id)->firstOrFail();

        $bookings = Booking::whereHas('availability', function ($query) use ($trip) {
            $query->where('trip_id', $trip->id);
        })->with(['bookingParticipants', 'user'])->get();

        return response()->json([
            'message' => 'Trip bookings retrieved successfully.',
            'bookings' => $bookings
        ]);
    }

    public function viewBookingParticipants($booking_id)
    {
        $guider = Auth::user();

        $booking = Booking::with(['bookingParticipants', 'availability.trip'])->findOrFail($booking_id);

        $booking_user = User::findOrFail($booking->user_id);

        if ($booking->availability->trip->guider_id !== $guider->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'message' => 'Booking participants retrieved successfully.',
            'tourist' => $booking_user,
            'participants' => $booking->bookingParticipants
        ]);
    }
}
