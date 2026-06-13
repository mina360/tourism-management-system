<?php

namespace App\Http\Controllers\Shared;

use App\Models\User;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function getAllUsers()
    {
        $users = User::with('roles')->get();

        return response()->json([
            'message' => 'all users returned successfully.',
            'all_users' => $users
        ]);
    }


    public function getAllGuiders()
    {
        $guiders = User::role('guider')
            ->with(['tourGuiderProfile', 'languages'])
            ->get();

        return response()->json([
            'message' => 'all guiders returned successfully.',
            'guiders' => $guiders
        ]);
    }

    public function getAllTourists()
    {
        return response()->json([
            'message' => 'all tourists returned successfully.',
            'all-tourists' => User::role('tourist')->get()
        ]);
    }

    public function getAllAdmins()
    {
        return response()->json([
            'message' => 'all admins returned successfully.',
            'all-admins' => User::role('admin')->get()
        ]);
    }

    public function getGuider($guider_id)
    {
        $guider = User::where('id', $guider_id)
            ->role('guider')
            ->firstOrFail();

        return response()->json([
            'guider' => $guider
        ]);
    }
}
