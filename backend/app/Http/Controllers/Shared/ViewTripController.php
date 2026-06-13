<?php

namespace App\Http\Controllers\Shared;

use App\Models\Trip;
use App\Models\Activity;
use App\Http\Controllers\Controller;

class ViewTripController extends Controller
{
    public function viewAllTrips()
    {
        $trips = Trip::with(['activities' => function ($query) {
            $query->withPivot('activity_type');
        }])->get();

        return response()->json([
            'message' => 'trips retrieved successfully',
            'trips' => $trips
        ]);
    }

    public function viewTripDetails($trip_id)
    {
        $trip = Trip::with([
            'activities',
            'availabilities',
            'category:id,category_name',
            'type:id,type',
            'startAddress:id,address',
            'endAddress:id,address',
            'guider:id,name',
            'hotel:id,name',
            // 'offer'
        ])->findOrFail($trip_id);

        return response()->json([
            'message' => 'trip retrieved successfully',
            'trip' => $trip,
        ]);
    }

    public function viewTripActivities($trip_id)
    {
        $trip = Trip::findOrFail($trip_id);
        return response()->json([
            'message' => 'trip activities retrieved successfully',
            'trip activities' => $trip->load('activities')
        ]);
    }

    public function viewTripAvailabilities($trip_id)
    {
        $trip = Trip::findOrFail($trip_id);
        return response()->json([
            'message' => 'trip availabilities retrieved successfully',
            'trip availabilities' => $trip->load('availabilities')
        ]);
    }

    public function viewActivity($act_id)
    {
        return response()->json([
            'activity' => Activity::findOrFail($act_id)
        ]);
    }
}
