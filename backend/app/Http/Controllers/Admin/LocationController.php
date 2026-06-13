<?php

namespace App\Http\Controllers\Admin;

use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class LocationController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'country' => 'required|string|min:4',
            'city' => 'required|string|min:4',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $location = Location::create($validated);

        if ($request->hasFile('image_path')) {
            try {
                $img_path = $request->file('image_path')->store('locations/images', 'public');
                $location->image_path = $img_path;
                $location->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'location created successfully.',
            'location' => $location
        ]);
    }

    public function edit(Request $request, $location_id)
    {
        $location = Location::findOrFail($location_id);

        $validated = $request->validate([
            'country' => 'nullable|string|min:4',
            'city' => 'nullable|string|min:4',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $location->city = $validated['city'] ?? $location->city;
        $location->country = $validated['country'] ?? $location->country;

        if ($request->hasFile('image_path')) {
            try {
                if ($location->image_path && Storage::disk('public')->exists($location->image_path)) {
                    Storage::disk('public')->delete($location->image_path);
                }
                $img_path = $request->file('image_path')->store('locations/images', 'public');
                $location->image_path = $img_path;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        $location->save();

        return response()->json([
            'message' => 'location updated successfully.',
            'location' => $location
        ]);
    }

    public function delete($location_id) {
        $location = Location::findOrFail($location_id);

        if ($location->image_path && Storage::disk('public')->exists($location->image_path)) {
            Storage::disk('public')->delete($location->image_path);
        }

        $deleted = $location->delete();

        if (! $deleted) {
            return response()->json([
                'error' => 'Failed to delete location.'
            ], 500);
        }

        return response()->json([
            'message' => 'location deleted successfully.'
        ]);
    }
}
