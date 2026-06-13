<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Models\Availability;
use App\Http\Controllers\Controller;

class CancelTripController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($availability_id)
    {
        $availability = Availability::with(['bookings', 'trip'])->findOrFail($availability_id);

        $availability->status = 'canceled';
        $availability->save();

        $users = $availability->bookings->pluck('user_id')->unique();

        foreach ($availability->bookings as $booking) {
            $user = $booking->user;
            $amount = $booking->total_price;

            $dollarsPerPoint = Setting::getValue('dollars_per_point');
            $points = $dollarsPerPoint > 0 ? $amount / $dollarsPerPoint : 0;

            if ($user) {
                $user->points_balance += $points;
                $user->save();

                $refundedUsers[$user->id] = [
                    'name' => $user->name,
                    'refunded_amount' => $amount,
                    'points_refunded' => $points,
                ];

                // send notification & email here
                // Notification::send($user, new TripCanceledNotification($availability));
            }
        }


        return response()->json([
            'message' => 'Availability canceled successfully.',
            'availability_title' => $availability->trip?->title,
            'affected_users' => $users,
        ]);
    }
}
