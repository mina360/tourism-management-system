<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Location;
use Illuminate\Http\Request;

class ViewLocationController extends Controller
{
    public function viewLocations () {

        return response()->json([
            'message' => 'locations retreived successfully',
            'locations' => Location::all()
        ]);
    }

    public function viewAddresses () {

        return response()->json([
            'message' => 'addresses retreived successfully',
            'addresses' => Address::with([
                'location'
            ])->get()
        ]);
    }

    public function viewAddress ($address_id) {
        return response()->json([
            'address' => Address::findOrFail($address_id)
        ]);
    }
    public function viewLocation ($location_id) {
        return response()->json([
            'location' => Location::findOrFail($location_id)
        ]);
    }
}
