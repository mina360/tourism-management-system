<?php

namespace App\Http\Controllers\TourGuider;

use App\Models\PrivateTripsRequests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PrivateTripsController extends Controller
{
    public function getTripsForGuider()
    {
        $guider = Auth::user();

        if (!$guider->hasRole('guider')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trips = PrivateTripsRequests::with([
            'tourist',
            'startAddress',
            'endAddress',
            'hotel',
            'activities.activity',
            'participants',
            'refinedTrip.bookings'
        ])
            ->where('guider_id', $guider->id)
            ->get();

        return response()->json([
            'message' => 'All private trips assigned to this guider',
            'private_trips' => $trips
        ]);
    }
}
