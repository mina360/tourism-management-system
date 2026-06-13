<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ViewUserBookingsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($user_id)
    {
        $bookings = User::findOrFail($user_id)->bookings()->get();

        return response()->json([
            'message' => 'User bookings retrieved successfully.',
            'userBookings' => $bookings
        ]);
    }
}
