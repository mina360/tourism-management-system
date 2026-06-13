<?php

namespace App\Http\Controllers\Tourist;

use Carbon\Carbon;
use App\Models\PrivateTrips;
use Illuminate\Http\Request;
use App\Models\PrivateTripsBooking;
use App\Http\Controllers\Controller;
use App\Models\PrivateTripsRequests;
use Illuminate\Support\Facades\Auth;
use App\Models\PrivateTripsActivities;
use App\Models\PrivateTripsParticipants;

class PrivateTripsController extends Controller
{
    // Create trip request
    public function createPrivateTripRequest(Request $request)
    {
        $tourist = Auth::user();

        $validated = $request->validate([
            'start_address_id' => 'required|exists:addresses,id',
            'end_address_id' => 'required|exists:addresses,id',
            'guider_id' => 'required|exists:users,id',
            'hotel_id' => 'required|exists:hotels,id',
            'adult_num' => 'required|integer|min:1',
            'child_num' => 'nullable|integer|min:0',
            'duration' => 'required|numeric',
            'date' => 'required|date',
            'phone_num' => 'required|integer',
            'approximate_budget' => 'nullable|string',
            'other_services' => 'nullable|string',
            'other_notes' => 'nullable|string',
            'activities' => 'required|array',
            'participants' => 'required|array',
        ]);

        $tripRequest = PrivateTripsRequests::create([
            'start_address_id' => $validated['start_address_id'],
            'end_address_id' => $validated['end_address_id'],
            'guider_id' => $validated['guider_id'],
            'tourist_id' => $tourist->id,
            'hotel_id' => $validated['hotel_id'],
            'adult_num' => $validated['adult_num'],
            'child_num' => $validated['child_num'] ?? 0,
            'duration' => $validated['duration'],
            'date' => $validated['date'],
            'phone_num' => $validated['phone_num'],
            'approximate_budget' => $validated['approximate_budget'] ?? null,
            'other_services' => $validated['other_services'] ?? null,
            'other_notes' => $validated['other_notes'] ?? null,
            'status' => 'pending',
        ]);

        foreach ($validated['activities'] as $activityId) {
            PrivateTripsActivities::create([
                'activity_id' => $activityId,
                'private_trips_requests_id' => $tripRequest->id,
            ]);
        }

        foreach ($validated['participants'] as $p) {
            PrivateTripsParticipants::create([
                'private_trips_requests_id' => $tripRequest->id,
                'name' => $p['name'],
                'birth_date' => $p['birth_date'],
                'national_num' => $p['national_num'] ?? null,
                'passport_num' => $p['passport_num'] ?? null,
            ]);
        }

        return response()->json([
            'message' => 'Private trip request created successfully',
            'request' => $tripRequest->load(['activities', 'participants']),
        ]);
    }

    // Update while pending
    public function updatePrivateTripRequest(Request $request, $requestId)
    {
        $tourist = Auth::user();

        $tripRequest = PrivateTripsRequests::where('id', $requestId)
            ->where('tourist_id', $tourist->id)
            ->firstOrFail();

        if ($tripRequest->status !== 'pending') {
            return response()->json(['message' => 'You can only edit requests that are pending'], 403);
        }

        $validated = $request->validate([
            'start_address_id' => 'required|exists:addresses,id',
            'end_address_id' => 'required|exists:addresses,id',
            'guider_id' => 'required|exists:users,id',
            'hotel_id' => 'required|exists:hotels,id',
            'adult_num' => 'required|integer|min:1',
            'child_num' => 'nullable|integer|min:0',
            'duration' => 'required|numeric',
            'date' => 'required|date',
            'phone_num' => 'required|integer',
            'accommodation_type' => 'nullable|string',
            'other_services' => 'nullable|string',
            'other_notes' => 'nullable|string',
            'activities' => 'required|array',
            'participants' => 'required|array',
        ]);

        $tripRequest->update($validated);

        $tripRequest->activities()->delete();
        $tripRequest->participants()->delete();

        foreach ($validated['activities'] as $activityId) {
            PrivateTripsActivities::create([
                'activity_id' => $activityId,
                'private_trips_requests_id' => $tripRequest->id,
            ]);
        }

        foreach ($validated['participants'] as $p) {
            PrivateTripsParticipants::create([
                'private_trips_requests_id' => $tripRequest->id,
                'name' => $p['name'],
                'birth_date' => $p['birth_date'],
                'national_num' => $p['national_num'] ?? null,
                'passport_num' => $p['passport_num'] ?? null,
            ]);
        }

        return response()->json([
            'message' => 'Private trip request updated successfully',
            'request' => $tripRequest->load(['activities', 'participants']),
        ]);
    }

    // View all requests
    public function getAllRequests()
    {
        $touristId = Auth::id();

        $requests = PrivateTripsRequests::with([
            'activities.activity',
            'participants',
            'guider',
            'hotel',
            'refinedTrip'
        ])
            ->where('tourist_id', $touristId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'All private trip requests for the tourist',
            'requests' => $requests
        ]);
    }

    // View refined trips
    public function getRefinedTrips()
    {
        $touristId = Auth::id();

        $trips = PrivateTrips::with(['request.activities.activity', 'request.participants', 'request.guider', 'request.hotel'])
            ->whereHas('request', fn($q) => $q->where('tourist_id', $touristId))
            ->get();

        return response()->json($trips);
    }

    // Accept refined trip
    public function acceptRefinedTrip($tripId)
    {
        $trip = PrivateTrips::findOrFail($tripId);

        if ($trip->status !== 'pending') {
            return response()->json(['message' => 'Trip is not pending'], 403);
        }

        $trip->status = 'accepted_by_tourist';
        $trip->save();

        PrivateTripsBooking::create([
            'private_trips_id' => $trip->id,
            'payment_status' => 'not_paid',
        ]);

        return response()->json([
            'message' => 'Refined trip accepted, you can now pay',
            'private_trip' => $trip,
        ]);
    }

    // Reject refined trip → keep for 1 day
    public function rejectRefinedTrip(Request $request, $tripId)
    {
        $trip = PrivateTrips::findOrFail($tripId);

        $trip->status = 'rejected_by_tourist';
        $trip->rejection_expiry = Carbon::now()->addDay(); // field must exist in DB
        $trip->save();

        return response()->json([
            'message' => 'Refined trip rejected. It will be deleted after 1 day if not updated.',
            'private_trip' => $trip,
        ]);
    }
}
