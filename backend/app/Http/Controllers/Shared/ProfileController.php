<?php

namespace App\Http\Controllers\Shared;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{

    public function viewMyPoints()
    {
        $user = Auth::user();
        return response()->json([
            'my-points' => $user->points->balance
        ]);
    }

    public function viewMyProfile()
    {
        $user = Auth::user();
        return response()->json([
            'my-profile' => $user
        ]);
    }

    public function editMyProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'nullable|string|min:1',
            'phone_num' => 'nullable|string|min:10|regex:/^[0-9]+$/',
            'national_num' => 'nullable|string|regex:/^[0-9]+$/',
            'passport_num' => 'nullable|string|regex:/^[0-9]+$/',
            'image_path' => 'image|nullable|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        if ($request->hasFile('image_path')) {
            try {
                if ($user->image_path && Storage::disk('public')->exists($user->image_path)) {
                    Storage::disk('public')->delete($user->image_path);
                }
                $img_path = $request->file('image_path')->store('users/profile_images', 'public');
                $user->image_path = $img_path;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }
        $user->name = $validated['name'] ?? $user->name;
        $user->phone_num = $validated['phone_num'] ?? $user->phone_num;
        $user->national_num = $validated['national_num'] ?? $user->national_num;
        $user->passport_num = $validated['passport_num'] ?? $user->passport_num;
        $user->save();

        return response()->json([
            'message' => 'Your Profile updated successfully .',
            'profile' => $user
        ]);
    }
}
