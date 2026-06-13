<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/resetPassword.php';
require __DIR__ . '/profile/profile.php';
require __DIR__ . '/users.php';
require __DIR__ . '/locations/location.php';
require __DIR__ . '/categories/categories.php';
require __DIR__ . '/attractions/attractions.php';
require __DIR__ . '/activities/activities.php';
require __DIR__ . '/attractions/attractions.php';
require __DIR__ . '/trips/trips.php';
require __DIR__ . '/favorites/favorites.php';
require __DIR__ . '/hotels/hotels.php';
require __DIR__ . '/bookings/bookings.php';
require __DIR__ . '/ratings/ratings.php';
require __DIR__ . '/ads/ads.php';
require __DIR__ . '/blacklist/requests.php';
require __DIR__ . '/offers/offers.php';
require __DIR__ . '/roles.php';
require __DIR__ . '/setttings.php';
require __DIR__ . '/dashboard.php';
require __DIR__ . '/privateTrips/privateTrips.php';

use App\Models\Trip;
use App\Models\User;
use App\Models\Favorite;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeminiChatController;

Route::post('/gemini-chat', [GeminiChatController::class, 'chat']);

Route::get('/report-data', function () {
    // Users per month
    $usersPerMonth = User::select(
        DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
        DB::raw("COUNT(*) as count")
    )
    ->groupBy('month')
    ->get();

    // Most favorited trips
    $topTrips = Favorite::select('trip_id', DB::raw('COUNT(*) as favorites_count'))
        ->groupBy('trip_id')
        ->orderByDesc('favorites_count')
        ->take(10)
        ->get();

    // Points per month (sum of points_balance of new users per month)
    $pointsPerMonth = User::select(
        DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
        DB::raw("SUM(points_balance) as points_awarded")
    )
    ->groupBy('month')
    ->get();

    return response()->json([
        'usersPerMonth' => $usersPerMonth,
        'topTrips' => $topTrips,
        'pointsPerMonth' => $pointsPerMonth,
    ]);
});
