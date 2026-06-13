<?php

namespace App\Http\Controllers\Tourist;

use App\Models\Trip;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function rateTrip(Request $request, $trip_id)
    {
        $trip = Trip::findOrFail($trip_id);
        $user = Auth::user();
        $bookings = $user->bookings;

        if (! $this->canRateTrip($bookings, $trip)) {
            return response()->json([
                'message' => 'You CANNOT rate this trip.'
            ], 422);
        }

        $validated = $request->validate([
            'rating' => 'required|decimal:0.0,5.0'
        ]);

        $rating = new Rating();
        $rating->rating = $validated['rating'];
        $rating->user_id = $user->id;
        $rating->trip_id = $trip->id;
        $rating->save();

        // recieve points
        $user->points_balance += (int) Setting::getValue('points_per_rating');
        $user->save();

        return response()->json([
            'message' => 'Rating added successfully, you recieved ' . Setting::getValue('points_per_rating'),
            'rating' => $rating
        ]);
    }

    public function editRate(Request $request, $rating_id)
    {
        $rating = Rating::findOrFail($rating_id);

        $validated = $request->validate([
            'rating' => 'sometimes|decimal:0.0,5.0'
        ]);

        if (Auth::id() !== $rating->user_id) {
            return response()->json([
                'message' => 'You CANNOT edit this rating.'
            ], 422);
        }

        $rating->rating = $validated['rating'];
        $rating->save();

        return response()->json([
            'message' => 'rating edited successfully.',
            'rating' => $rating
        ]);
    }

    private function canRateTrip($bookings, $trip)
    {
        $count = 0;
        foreach ($bookings as $booking) {
            $availability = $booking->availability;
            $av_trip = $availability->trip;
            if ($av_trip->id === $trip->id) {
                $count++;
            }
        }
        if ($count > 0) return true;
        return false;
    }
}
