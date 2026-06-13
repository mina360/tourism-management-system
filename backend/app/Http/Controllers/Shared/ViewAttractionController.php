<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Attraction;
use Illuminate\Http\Request;

class ViewAttractionController extends Controller
{
    public function viewAttractions()
    {

        return response()->json([
            'message' => 'attractions retreived successfully',
            'attractions' => Attraction::with(['address', 'address.location'])->get()
        ]);
    }

    public function viewAttraction($attraction_id)
    {
        return response()->json([
            'message' => 'attraction retrieved successfully',
            'attraction' => Attraction::with(['address', 'address.location'])->findOrFail($attraction_id)
        ]);
    }
}
