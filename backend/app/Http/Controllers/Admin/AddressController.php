<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Support\Facades\Storage;

class AddressController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'address' => 'required|string|min:4',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $address = Address::create($validated);

        if ($request->hasFile('image_path')) {
            try {
                $img_path = $request->file('image_path')->store('addresses/images', 'public');
                $address->image_path = $img_path;
                $address->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'address created successfully.',
            'address' => $address
        ]);
    }

    public function edit(Request $request, $address_id)
    {
        $address = Address::findOrFail($address_id);

        $validated = $request->validate([
            'location_id' => 'nullable|exists:locations,id',
            'address' => 'nullable|string|min:4',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $address->address = $validated['address'] ?? $address->address;
        $address->location_id = $validated['location_id'] ?? $address->location_id;

        if ($request->hasFile('image_path')) {
            try {
                if ($address->image_path && Storage::disk('public')->exists($address->image_path)) {
                    Storage::disk('public')->delete($address->image_path);
                }
                $img_path = $request->file('image_path')->store('addresses/images', 'public');
                $address->image_path = $img_path;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        $address->save();

        return response()->json([
            'message' => 'address updated successfully.',
            'address' => $address
        ]);
    }

    public function delete($address_id)
    {
        $address = Address::findOrFail($address_id);

        if ($address->image_path && Storage::disk('public')->exists($address->image_path)) {
            Storage::disk('public')->delete($address->image_path);
        }

        $deleted = $address->delete();

        if (! $deleted) {
            return response()->json([
                'error' => 'Failed to delete address.'
            ], 500);
        }

        return response()->json([
            'message' => 'address deleted successfully.'
        ]);
    }
}
