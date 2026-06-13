<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Trip;

class ViewRatingsController extends Controller
{
    public function viewTripRatings($trip_id)
    {
        $trip = Trip::findOrFail($trip_id);
        return response()->json([
            'ratings' => $trip->ratings()->with(['user'])->get()
        ]);
}

    public function viewRating($rating_id)
    {
        return response()->json([
            'rating' => Rating::findOrFail($rating_id)
        ]);
    }
}
