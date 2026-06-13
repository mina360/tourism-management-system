<?php

namespace App\Http\Controllers\Tourist;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function addTripToFav($trip_id)
    {
        $trip = Trip::findOrFail($trip_id);

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'error' => 'User not authenticated'
            ], 401);
        }

        // Prevent duplicate favorites
        if (!$user->favoriteTrips()->where('trip_id', $trip_id)->exists()) {
            $user->favoriteTrips()->attach($trip_id);

            return response()->json([
                'message' => 'Trip added to favorites successfully',
                'trip' => $trip
            ]);
        }

        return response()->json([
            'message' => 'Trip is already in favorites'
        ], 400);
    }

    public function removeTripFromFav($trip_id)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => 'User not authenticated'
            ], 401);
        }

        if (!$user->favoriteTrips()->where('trip_id', $trip_id)->exists()) {
            return response()->json([
                'error' => 'Trip not found in favorites'
            ], 404);
        }

        $user->favoriteTrips()->detach($trip_id);

        return response()->json([
            'message' => 'Trip removed from favorites successfully'
        ]);
    }

    public function viewFavorites()
    {
        $user = Auth::user();

        return response()->json([
            'message' => 'favorites retrieved successfully',
            'favorites' => $user->favoriteTrips
        ]);
    }
}
