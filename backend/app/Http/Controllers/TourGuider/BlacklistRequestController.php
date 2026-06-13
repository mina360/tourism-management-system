<?php

namespace App\Http\Controllers\TourGuider;

use App\Models\User;
use App\Models\Availability;
use Illuminate\Http\Request;
use App\Models\BlacklistRequest;
use App\Http\Controllers\Controller;

class BlacklistRequestController extends Controller
{
    /**
     * Display a listing of the blacklist requests created by the authenticated guider.
     */
    public function viewAll()
    {
        $requests = BlacklistRequest::with(['tourist', 'availability.trip'])
            ->where('guider_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'data' => $requests
        ]);
    }

    /**
     * Store a new blacklist request.
     */
    public function add(Request $request)
    {
        $request->validate([
            'tourist_id' => 'required|exists:users,id',
            'availability_id' => 'required|exists:availabilities,id',
            'reason' => 'required|string|min:5',
            'notes' => 'nullable|string'
        ]);

        $availability = Availability::findOrFail($request->availability_id);

        if ($availability->trip->guider_id !== auth()->id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: You are not the guider of this trip.'
            ], 403);
        }

        $trip = $availability->trip;
        $tourist = User::findOrFail($request->tourist_id);

        if ($tourist->isBlacklistedFromTrip($trip)) {
            return response()->json([
                'status' => false,
                'message' => 'This user is already blocked for this trip or globally.'
            ], 422);
        }

        if ($availability->trip->guider_id !== auth()->id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: You are not the guider of this trip.'
            ], 403);
        }

        $exists = BlacklistRequest::where([
            'guider_id' => auth()->id(),
            'tourist_id' => $request->tourist_id,
            'availability_id' => $request->availability_id,
        ])->whereIn('status', ['pending', 'accepted'])->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Blacklist request already exists.'
            ], 422);
        }

        $blacklist = BlacklistRequest::create([
            'guider_id' => auth()->id(),
            'tourist_id' => $request->tourist_id,
            'availability_id' => $request->availability_id,
            'reason' => $request->reason,
            'notes' => $request->notes,
            'status' => 'pending',
            'block_globally' => false
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Blacklist request submitted successfully.',
            'data' => $blacklist
        ]);
    }

    /**
     * Display the specified blacklist request.
     */
    public function show($id)
    {
        $blacklist = BlacklistRequest::with(['tourist', 'availability.trip'])
            ->where('guider_id', auth()->id())
            ->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $blacklist
        ]);
    }
}
