<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UsersController extends Controller
{
    public function createUser()
    {
        return response()->json([
            'message' => 'you are an admin you can create a new user.'
        ]);
    }

    public function deleteUser($user_id)
    {
        $user = User::findOrFail($user_id);
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    public function viewUserProfile($user_id)
    {
        $user = User::with('roles')
            ->findOrFail($user_id);

        return response()->json([
            'message' => 'User retrieved successfully',
            'user_profile' => $user
        ]);
    }
}
