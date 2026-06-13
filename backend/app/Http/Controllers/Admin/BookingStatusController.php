<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Availability;

class BookingStatusController extends Controller
{
    public function acceptBooking($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        $booking->status = 'accepted';
        $booking->reason = null;
        $booking->save();

        //send email & notification to the user that their booking was accepted

        return response()->json([
            'message' => 'You accepted this booking'
        ]);
    }

    public function rejectBooking(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        $validated = $request->validate([
            'reason' => ['required', Rule::in(Booking::REASONS)],
        ]);

        $booking->status = 'rejected';
        $booking->reason = $validated['reason'];
        $booking->save();

        //send email & notification to the user that their booking was rejected

        return response()->json([
            'message' => 'You rejected this booking',
            'reason' => "there is a problem with your " . $validated['reason'] . ", please modify it shortly."
        ]);
    }

    public function viewBookingDetails($booking_id)
    {
        $booking = Booking::with([
            'bookingActivities.activityTrip.activity:id,name',
            'bookingActivities.activityTrip.trip:id,title',

            'flightBookings.flightClass:id,class,price',

            'roomBookings.room:id,type,price,capacity,hotel_id',
            'roomBookings.room.hotel:id,name,address_id',
            'roomBookings.room.hotel.address:id,address',

            'bookingParticipants',
        ])->findOrFail($booking_id);

        $avai = Availability::with(['trip.activities', 'trip.guider', 'trip.ratings'])->findOrFail($booking->availability_id);

        return response()->json([
            'message' => 'User booking details retrieved successfully',
            'booking_details' => $booking,
            'avai' => $avai,
        ]);
    }

    public function viewAvailabilityBookings($avai_id)
    {
        $availability = Availability::with(['trip'])->findOrFail($avai_id);

        return response()->json([
            'message' => 'availability bookings retrieved successfully',
            'availability' => $availability,
            'bookings' => Booking::where('availability_id', $availability->id)->get()
        ]);
    }
}
