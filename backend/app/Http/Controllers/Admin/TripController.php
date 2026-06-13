<?php

namespace App\Http\Controllers\Admin;

use App\Models\Trip;
use App\Models\User;
use App\Models\Availability;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class TripController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required',
            'start_address_id' => 'required|exists:addresses,id',
            'end_address_id' => 'required|exists:addresses,id',
            'category_id' => 'required|exists:categories,id',
            'type_id' => 'required|exists:types,id',
            'duration' => 'required|integer',
            'adult_price' => 'required|numeric',
            'child_price' => 'required|numeric',
            'capacity' => 'required|integer',
            'status' => 'nullable|string',
            'hotel_id' => 'required|exists:hotels,id',
            'guider_id' => 'required|exists:users,id',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $trip = Trip::create($validated);

        if ($request->hasFile('image_path')) {
            try {
                $img_path = $request->file('image_path')->store('trips/images', 'public');
                $trip->image_path = $img_path;
                $trip->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'Trip created successfully',
            'trip' => $trip
        ]);
    }

    public function edit(Request $request, $trip_id)
    {
        $trip = Trip::findOrFail($trip_id);

        $validated = $request->validate([
            'title' => 'nullable|string',
            'description' => 'nullable',
            'start_address_id' => 'nullable|exists:addresses,id',
            'end_address_id' => 'nullable|exists:addresses,id',
            'category_id' => 'nullable|exists:categories,id',
            'type_id' => 'nullable|exists:types,id',
            'duration' => 'nullable|integer',
            'adult_price' => 'nullable|numeric',
            'child_price' => 'nullable|numeric',
            'capacity' => 'nullable|integer',
            'status' => 'nullable|string',
            'hotel_id' => 'nullable|exists:hotels,id',
            'guider_id' => 'nullable|exists:users,id',
            'image_path' => 'nullable|image',
        ]);


        if ($request->hasFile('image_path')) {
            if ($trip->image_path) {
                Storage::disk('public')->delete($trip->image_path);
            }
            try {
                $img_path = $request->file('image_path')->store('trips/images', 'public');
                $validated['image_path'] = $img_path;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        $trip->update($validated);


        return response()->json([
            'message' => 'Trip updated successfully',
            'trip updated' => $trip
        ]);
    }

    public function delete($trip_id)
    {
        $trip = Trip::findOrFail($trip_id);

        try {
            if ($trip->image_path) {
                Storage::disk('public')->delete($trip->image_path);
            }

            $trip->delete();

            return response()->json([
                'message' => 'Trip deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete trip: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addActivityToTrip(Request $request, $trip_id)
    {
        $trip = Trip::findOrFail($trip_id);

        $validated = $request->validate([
            'activities' => 'required|array',
            'activities.*.id' => 'exists:activities,id',
            'activities.*.type' => 'required|string'
        ]);

        $activitiesWithTypes = [];
        foreach ($validated['activities'] as $activity) {
            $activitiesWithTypes[$activity['id']] = ['activity_type' => $activity['type']];
        }

        $trip->activities()->syncWithoutDetaching($activitiesWithTypes);

        return response()->json([
            'message' => 'Activities added successfully to the trip',
            'trip' => $trip->load('activities')
            // Laravel fetches the related activities immediately in one query, instead of making multiple queries later.
        ]);
    }


    public function removeActivityFromTrip($trip_id, $activity_id)
    {
        $trip = Trip::findOrFail($trip_id);

        if ($trip->activities()->find($activity_id)) {
            $trip->activities()->detach($activity_id);

            return response()->json([
                'message' => 'Activity removed successfully'
            ]);
        }

        return response()->json([
            'error' => 'Activity not found in this trip'
        ], 404);
    }

    public function addAvailabilityToTrip(Request $request, $trip_id)
    {
        $trip = Trip::findOrFail($trip_id);

        $validated = $request->validate([
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
            'capacity' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);

        $existingAvailability = Availability::where('trip_id', $trip_id)
            ->where('start_date', $validated['start_date'])
            ->where('end_date', $validated['end_date'])
            ->first();

        if ($existingAvailability) {
            return response()->json([
                'error' => 'Availability already exists for this trip on these dates'
            ], 400);
        }

        $validated['capacity'] = $validated['capacity'] ?? $trip->capacity;

        $availability = Availability::create([
            'trip_id' => $trip_id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'capacity' => $validated['capacity']
        ]);

        return response()->json([
            'message' => 'Availability added to trip successfully',
            'availability' => $availability
        ]);
    }

    public function editAvailabilityInTrip(Request $request, $trip_id, $availability_id)
    {
        $trip = Trip::findOrFail($trip_id);
        $availability = Availability::where('trip_id', $trip_id)->findOrFail($availability_id);

        $validated = $request->validate([
            'start_date' => 'nullable|date|before:end_date',
            'end_date' => 'nullable|date|after:start_date',
            'capacity' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);

        $availability->update($validated);

        return response()->json([
            'message' => 'Availability updated successfully',
            'availability' => $availability
        ]);
    }

    public function removeAvailabilityFromTrip($trip_id, $availability_id)
    {
        $trip = Trip::findOrFail($trip_id);
        $availability = Availability::where('trip_id', $trip_id)->findOrFail($availability_id);

        $availability->delete();

        return response()->json([
            'message' => 'Availability removed successfully'
        ]);
    }

    public function viewAssignedTrips($guider_id)
    {
        $guider = User::findOrFail($guider_id);
        $guider_trips = $guider->guidedTrips()->get();

        return response()->json([
            'message' => 'guider trips returned successfully',
            'guider_trips' => $guider_trips
        ]);
    }
}
