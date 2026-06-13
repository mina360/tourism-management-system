<?php

namespace App\Http\Controllers\Admin;

use App\Models\Attraction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AttractionController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'address_id' => 'exists:addresses,id',
            'attraction_name' => 'required|string|min:4',
            'info' => 'required|min:10',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $attraction = Attraction::create($validated);

        if ($request->hasFile('image_path')) {
            try {
                $img_path = $request->file('image_path')->store('attractions/images', 'public');
                $attraction->image_path = $img_path;
                $attraction->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        // Add full image URL
        $attraction->image_url = $attraction->image_path ? asset('storage/' . $attraction->image_path) : null;

        return response()->json([
            'message' => 'Attraction created successfully.',
            'attraction' => $attraction
        ]);
    }

    public function edit(Request $request, $attraction_id)
    {
        $attraction = Attraction::findOrFail($attraction_id);

        $validated = $request->validate([
            'address_id' => 'nullable|exists:addresses,id',
            'attraction_name' => 'nullable|string|min:4',
            'info' => 'nullable|min:4',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $attraction->address_id = $validated['address_id'] ?? $attraction->address_id;
        $attraction->attraction_name = $validated['attraction_name'] ?? $attraction->attraction_name;
        $attraction->info = $validated['info'] ?? $attraction->info;

        if ($request->hasFile('image_path')) {
            try {
                if ($attraction->image_path && Storage::disk('public')->exists($attraction->image_path)) {
                    Storage::disk('public')->delete($attraction->image_path);
                }
                $img_path = $request->file('image_path')->store('attractions/images', 'public');
                $attraction->image_path = $img_path;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        $attraction->save();

        return response()->json([
            'message' => 'attraction updated successfully.',
            'attraction' => $attraction
        ]);
    }

    public function delete($attraction_id)
    {
        $attraction = Attraction::findOrFail($attraction_id);

        if ($attraction->image_path && Storage::disk('public')->exists($attraction->image_path)) {
            Storage::disk('public')->delete($attraction->image_path);
        }

        $deleted = $attraction->delete();

        if (! $deleted) {
            return response()->json([
                'error' => 'Failed to delete attraction.'
            ], 500);
        }

        return response()->json([
            'message' => 'attraction deleted successfully.'
        ]);
    }
}
