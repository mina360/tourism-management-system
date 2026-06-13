<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function viewAllSettings() {
        return response()->json([
            'message' => 'settings retrieved successfully',
            'settings' => Setting::all()
        ]);
    }

    public function editSetting(Request $request, $setting_id)
    {
        $validated = $request->validate([
            'value' => 'required|string'
        ]);

        $setting = Setting::findOrFail($setting_id);
        $setting->value = $validated['value'];
        $setting->save();

        return response()->json([
            'message' => 'setting updated successfully',
            'setting' => $setting
        ]);
    }
}
