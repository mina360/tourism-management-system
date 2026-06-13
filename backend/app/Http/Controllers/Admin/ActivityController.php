<?php

namespace App\Http\Controllers\Admin;

use App\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function addActivity(Request $request)
    {
        $validated = $request->validate([
            'address_id' => 'required|integer|exists:addresses,id',
            'attraction_id' => 'required|integer|exists:attractions,id',
            'name' => 'string|min:4|required',
            'description' => 'string|min:4|required',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'duration' => 'required',
            'adult_price' => 'required',
            'child_price' => 'required',
        ]);

        $activity = Activity::create($validated);

        if ($request->hasFile('image_path')) {
            try {
                $img_path = $request->file('image_path')->store('activities/images', 'public');
                $activity->image_path = $img_path;
                $activity->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'activity created successfully.',
            'activity' => $activity
        ]);
    }

    public function editActivity(Request $request, $id)
    {
        $activity = Activity::with([
            'address', 'address.location',
            'attraction'
        ])->findOrFail($id);

        $validated = $request->validate([
            'address_id'   => 'nullable|integer|exists:addresses,id',
            'attraction_id' => 'nullable|integer|exists:attractions,id',
            'name'         => 'string|min:4|nullable',
            'description'  => 'string|min:4|nullable',
            'image_path'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'duration'     => 'nullable',
            'adult_price'  => 'nullable',
            'child_price'  => 'nullable',
        ]);

        $activity->update($validated);

        if ($request->hasFile('image_path')) {
            try {
                // delete old image if exists
                if ($activity->image_path && Storage::disk('public')->exists($activity->image_path)) {
                    Storage::disk('public')->delete($activity->image_path);
                }

                $img_path = $request->file('image_path')->store('activities/images', 'public');
                $activity->image_path = $img_path;
                $activity->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'Activity updated successfully.',
            'activity' => $activity
        ]);
    }

    public function viewAll()
    {
        $acts = Activity::with([
            'address', 'address.location',
            'attraction'
        ])->get();

        return response()->json([
            'message' => 'all activities retrieved successfully',
            'activities' => $acts
        ]);
    }
}
