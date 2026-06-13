<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;

class RatingController extends Controller
{
    public function deleteRating($rating_id)
    {
        $rating = Rating::findOrFail($rating_id);
        $rating->delete();

        return response()->json([
            'message' => 'rating deleted successfully.'
        ]);
    }
}
