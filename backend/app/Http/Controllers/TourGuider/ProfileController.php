<?php

namespace App\Http\Controllers\TourGuider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\TourGuiderProfile;

class ProfileController extends Controller
{
    public function view()
    {
        $user = Auth::user();

        if (!$user->hasRole('guider')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'profile' => $user->load(['tourGuiderProfile', 'languages']),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('guider')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'nullable|string|min:1',
            'phone_num' => 'nullable|string|min:10|regex:/^[0-9]+$/',
            'national_num' => 'nullable|string|regex:/^[0-9]+$/',
            'passport_num' => 'nullable|string|regex:/^[0-9]+$/',
            'image_path' => 'image|nullable|mimes:jpeg,png,jpg,gif|max:2048',
            'experiences' => 'nullable|string',
            'specializations' => 'nullable|string',
            'language_ids' => 'nullable|array',
            'language_ids.*' => 'exists:languages,id',
        ]);

        if ($request->hasFile('image_path')) {
            try {
                if ($user->image_path && Storage::disk('public')->exists($user->image_path)) {
                    Storage::disk('public')->delete($user->image_path);
                }
                $user->image_path = $request->file('image_path')->store('users/profile_images', 'public');
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        $user->update([
            'name' => $validated['name'] ?? $user->name,
            'phone_num' => $validated['phone_num'] ?? $user->phone_num,
            'national_num' => $validated['national_num'] ?? $user->national_num,
            'passport_num' => $validated['passport_num'] ?? $user->passport_num,
        ]);
        $user->save();

        $profile = $user->tourGuiderProfile ?? new TourGuiderProfile(['user_id' => $user->id]);
        $profile->experiences = $validated['experiences'] ?? $profile->experiences;
        $profile->specializations = $validated['specializations'] ?? $profile->specializations;
        $profile->save();

        if (isset($validated['language_ids'])) {
            $user->languages()->sync($validated['language_ids']);
        }

        return response()->json([
            'message' => 'Profile updated successfully.',
            'profile' => $user->load(['tourGuiderProfile', 'languages']),
        ]);
    }
}
