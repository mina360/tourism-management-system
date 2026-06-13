<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ad;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'ad_img_path' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('ad_img_path')) {
            try {
                $img_path = $request->file('ad_img_path')->store('ads/images', 'public');
                $ad = new Ad();
                $ad->ad_img_path = $img_path;
                $ad->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'ad added successfully.',
            'ad' => $ad
        ]);
    }

    public function remove($ad_id)
    {

        $ad = Ad::findOrFail($ad_id);

        if ($ad->ad_img_path && Storage::disk('public')->exists($ad->ad_img_path)) {
            Storage::disk('public')->delete($ad->ad_img_path);
        }

        $deleted = $ad->delete();

        if (! $deleted) {
            return response()->json([
                'error' => 'Failed to delete ad.'
            ], 500);
        }

        return response()->json([
            'message' => 'ad removed successfully.',
        ]);
    }
}
