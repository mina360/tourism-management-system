<?php

namespace App\Http\Controllers\Tourist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewBookingsController extends Controller
{
    public function viewMyBookings()
    {
        // Eager load all relationships, including ratings for trips
        $bookings = Auth::user()->bookings()->with([
            // 'bookingActivities.activityTrip.trip.ratings', // load ratings to compute average
            'roomBookings',
            'flightBookings',
            'availability:id,start_date',
        ])->get();

        // Compute average_rating for each trip
        $bookings->each(function ($booking) {
            $booking->bookingActivities->each(function ($activity) {
                $trip = $activity->activityTrip->trip;

                // Calculate average rating
                $trip->average_rating = $trip->ratings->avg('rating');
            });
        });

        return response()->json([
            'message' => 'Bookings retrieved successfully.',
            'bookings' => $bookings,
        ]);
    }
}
