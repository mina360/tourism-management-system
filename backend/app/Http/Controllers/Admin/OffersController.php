<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Trip;
use Illuminate\Http\Request;

class OffersController extends Controller
{
    // 1. Add or update offer for a trip
    public function addOfferToTrip(Request $request, $trip_id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'discount_percentage' => 'required|integer|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $trip = Trip::findOrFail($trip_id);

        // If offer exists, update it. Otherwise, create a new one.
        $offer = $trip->offer()->updateOrCreate(
            ['trip_id' => $trip->id],
            [
                'title' => $request->title,
                'discount_percentage' => $request->discount_percentage,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]
        );

        return response()->json([
            'message' => 'Offer saved successfully',
            'offer' => $offer
        ]);
    }

    // 2. Edit an existing offer
    public function editOffer(Request $request, $offer_id)
    {
        $offer = Offer::findOrFail($offer_id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'discount_percentage' => 'required|integer|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $offer->update($request->only([
            'title',
            'discount_percentage',
            'start_date',
            'end_date'
        ]));

        return response()->json([
            'message' => 'Offer updated successfully',
            'offer' => $offer
        ]);
    }

    // 3. View all offers (with their trips)
    // public function viewAllOffers()
    // {
    //     $offers = Offer::with('trip')->get();

    //     return response()->json([
    //         'message' => 'All offers retrieved successfully',
    //         'offers' => $offers
    //     ]);
    // }

    // 4. View the offer for a specific trip
    public function viewTripOffer($trip_id)
    {
        $trip = Trip::with('offer')->findOrFail($trip_id);

        return response()->json([
            'message' => 'Trip offer retrieved successfully',
            'trip' => $trip->only(['id', 'title']),
            'offer' => $trip->offer
        ]);
    }

    // 5. View a single offer
    public function viewOffer($offer_id)
    {
        $offer = Offer::with('trip')->findOrFail($offer_id);

        return response()->json([
            'message' => 'Offer retrieved successfully',
            'offer' => $offer
        ]);
    }

    // 6. Delete an offer
    public function deleteOffer($offer_id)
    {
        $offer = Offer::findOrFail($offer_id);
        $offer->delete();

        return response()->json([
            'message' => 'Offer deleted successfully'
        ]);
    }
}
