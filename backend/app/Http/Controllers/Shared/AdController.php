<?php

namespace App\Http\Controllers\Shared;

use App\Models\Ad;
use App\Http\Controllers\Controller;

class AdController extends Controller
{
    public function viewAll()
    {
        return response()->json([
            'message' => 'ads retreived successfully',
            'ads' => Ad::all()
        ]);
    }
}
