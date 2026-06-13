<?php

namespace App\Http\Controllers\Admin;

use App\Models\PrivateTrips;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PrivateTripsRequests;

class PrivateTripsController extends Controller
{
    // Show all pending requests
    public function getPrivateTripRequests()
    {
        $requests = PrivateTripsRequests::with(['activities.activity', 'participants', 'guider', 'hotel', 'tourist', 'refinedTrip'])
            ->get();

        return response()->json($requests);
    }

    public function getPrivateTripRequestDetails($private_trip_id)
    {
        $requests = PrivateTripsRequests::with(['activities.activity', 'participants', 'guider', 'hotel', 'tourist', 'refinedTrip'])
            ->findOrFail($private_trip_id);

        return response()->json($requests);
    }

    public function getPrivateTripRequestsCard()
    {
        $requests = PrivateTripsRequests::with(['guider'])->get();

        return response()->json($requests);
    }

    // Accept request → create refined trip
    public function acceptRequest(Request $request, $requestId)
    {
        $tripRequest = PrivateTripsRequests::findOrFail($requestId);

        if ($tripRequest->status !== 'pending') {
            return response()->json(['message' => 'Request is not pending'], 403);
        }

        $validated = $request->validate([
            'final_date' => 'nullable|date',
            'final_price' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        $tripRequest->status = 'accepted_by_admin';
        $tripRequest->save();

        $refinedTrip = PrivateTrips::create([
            'request_id' => $tripRequest->id,
            'final_date' => $validated['final_date'] ?? $tripRequest->date,
            'final_price' => $validated['final_price'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending', // waiting for tourist
            'rejection_reason' => null,
        ]);

        return response()->json([
            'message' => 'Request accepted and refined trip created',
            'private_trip' => $refinedTrip,
        ]);
    }

    // Reject request → with reason
    public function rejectRequest(Request $request, $requestId)
    {
        $tripRequest = PrivateTripsRequests::findOrFail($requestId);

        if ($tripRequest->status !== 'pending') {
            return response()->json(['message' => 'Request is not pending'], 403);
        }

        $validated = $request->validate([
            'reason' => 'required|string',
        ]);

        $tripRequest->status = 'rejected_by_admin';
        $tripRequest->save();

        // We still create a "refinedTrip" for visibility
        $refinedTrip = PrivateTrips::create([
            'request_id' => $tripRequest->id,
            'final_date' => $tripRequest->date,
            'final_price' => null,
            'notes' => null,
            'status' => 'rejected_by_admin',
            'rejection_reason' => $validated['reason'],
        ]);

        return response()->json([
            'message' => 'Request rejected',
            'private_trip' => $refinedTrip,
        ]);
    }
}
