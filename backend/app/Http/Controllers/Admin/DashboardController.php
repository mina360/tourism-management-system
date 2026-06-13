<?php

namespace App\Http\Controllers\Admin;

use App\Models\Trip;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\BlacklistRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function stats()
    {
        // 1. Trips booked per month (last 12 months)
        $tripsPerMonth = Booking::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as trips')
        )
            ->where('created_at', '>=', now()->subYear())
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => date('M', mktime(0, 0, 0, $item->month, 1)),
                    'trips' => $item->trips
                ];
            });

        $blacklistTrend = BlacklistRequest::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(DISTINCT tourist_id) as total_blacklisted')
        )
            ->where('status', 'accepted')
            ->where('block_globally', true) // optional: global only
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get()
            ->map(fn($item) => [
                'month' => date('M', mktime(0, 0, 0, $item->month, 1)),
                'total_blacklisted' => $item->total_blacklisted
            ]);

        // Average ratings per guide (assuming you have a rating column on Booking)
        $avgRatingsPerTrip = Trip::with('ratings')
            ->get()
            ->map(fn($trip) => [
                'trip' => $trip->title,
                'avg_rating' => round($trip->ratings()->avg('rating') ?? 0, 2),
                'ratings_count' => $trip->ratings()->count()
            ]);

        $bookingsPerMonth = Booking::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total_bookings')
        )
            ->where('created_at', '>=', now()->subYear())
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get()
            ->map(fn($item) => [
                'month' => date('M', mktime(0, 0, 0, $item->month, 1)),
                'total_bookings' => $item->total_bookings
            ]);

        return response()->json([
            'tripsPerMonth' => $tripsPerMonth,
            'blacklistTrend' => $blacklistTrend,
            'avgRatingsPerTrip' => $avgRatingsPerTrip,
            'bookingsPerMonth' => $bookingsPerMonth
        ]);
    }
}
