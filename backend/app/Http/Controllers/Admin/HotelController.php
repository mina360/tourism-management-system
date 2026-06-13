<?php

namespace App\Http\Controllers\Admin;

use App\Models\Hotel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    public function add(Request $request)
    {
        // Validate input including file upload
        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'name' => 'required|string',
            'website' => 'required|string',
            'contact_num' => 'required|integer',
            'image_path' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Create hotel without image first
        $hotel = Hotel::create($validated);

        // Handle image upload if present
        if ($request->hasFile('image_path')) {
            try {
                $img_path = $request->file('image_path')->store('hotels/images', 'public');
                $hotel->image_path = $img_path;
                $hotel->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        // Refresh the model to include updated image path
        $hotel->refresh();

        return response()->json([
            'message' => 'Hotel created successfully',
            'hotel' => $hotel
        ]);
    }


    public function edit(Request $request, $hotel_id)
    {
        $hotel = Hotel::findOrFail($hotel_id);

        // Validate input including file upload
        $validated = $request->validate([
            'address_id' => 'nullable|exists:addresses,id',
            'name' => 'nullable|string',
            'website' => 'nullable|string',
            'contact_num' => 'nullable|integer',
            'image_path' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload if present
        if ($request->hasFile('image_path')) {
            // Delete old image if exists
            if ($hotel->image_path) {
                Storage::disk('public')->delete($hotel->image_path);
            }

            try {
                $img_path = $request->file('image_path')->store('hotels/images', 'public');
                $validated['image_path'] = $img_path; // merge path into validated data
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        // Update hotel with validated data (including new image path if uploaded)
        $hotel->update($validated);

        // Refresh the model to include updated image path
        $hotel->refresh();

        return response()->json([
            'message' => 'Hotel updated successfully',
            'hotel' => $hotel
        ]);
    }


    public function delete($hotel_id)
    {
        $hotel = Hotel::findOrFail($hotel_id);

        try {
            if ($hotel->image_path) {
                Storage::disk('public')->delete($hotel->image_path);
            }

            $hotel->delete();

            return response()->json([
                'message' => 'Hotel deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete trip: ' . $e->getMessage()
            ], 500);
        }
    }

    public function viewAllHotels()
    {
        return response()->json([
            'message' => 'hotels retrieved successfully',
            'hotels' => Hotel::with(['address'])->get()
        ]);
    }

    public function viewHotelDetails($hotel_id)
    {
        return response()->json([
            'message' => 'hotel details retrieved successfully',
            'hotel' => Hotel::with(['address'])->findOrFail($hotel_id)
        ]);
    }

    public function getHotelRooms($hotel_id)
    {
        $hotel = Hotel::findOrFail($hotel_id);

        $rooms = $hotel->rooms()->get();

        if (! $rooms) {
            return response()->json([
                'message' => 'no rooms in this hotel'
            ]);
        }

        return response()->json([
            'message' => 'rooms retrieved successfully',
            'rooms' => $rooms
        ]);
    }
}
