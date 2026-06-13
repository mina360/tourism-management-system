<?php

namespace App\Http\Controllers\TourGuider;

use App\Models\Trip;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ViewTripController extends Controller
{
    public function allTrips()
    {
        $trips = Trip::with(['activities.attraction'])->get();

        return response()->json([
            'message' => 'All trips retrieved successfully.',
            'trips' => $trips
        ]);
    }

    public function myAssignedTrips()
    {
        $user = Auth::user();

        $trips = Trip::where('guider_id', $user->id)
            ->with(['activities.attraction'])
            ->get();

        return response()->json([
            'message' => 'Assigned trips retrieved successfully.',
            'my_trips' => $trips
        ]);
    }

    public function myTripHistory()
    {
        $user = Auth::user();

        $trips = Trip::where('guider_id', $user->id)
            ->where('status', 'completed')
            ->with(['activities.attraction'])
            ->get();

        return response()->json([
            'message' => 'Your trip history retrieved successfully.',
            'history' => $trips
        ]);
    }

    public function viewTrip($tripId)
    {
        $trip = Trip::with(['activities.attraction', 'availabilities'])->findOrFail($tripId);

        return response()->json([
            'message' => 'Trip details retrieved.',
            'trip' => $trip
        ]);
    }
}
