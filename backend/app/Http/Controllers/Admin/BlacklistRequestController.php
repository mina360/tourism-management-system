<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlacklistRequest;

class BlacklistRequestController extends Controller
{
    /**
     * Show all blacklist requests.
     */
    public function viewAll()
    {
        $requests = BlacklistRequest::with(['guider', 'tourist', 'availability.trip'])
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'data' => $requests
        ]);
    }

    /**
     * Show details of a specific blacklist request.
     */
    public function show($id)
    {
        $request = BlacklistRequest::with(['guider', 'tourist', 'availability.trip'])
            ->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $request
        ]);
    }

    /**
     * Approve or deny a blacklist request.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,denied',
            'block_globally' => 'required_if:status,accepted|boolean',
        ]);

        $blacklist = BlacklistRequest::findOrFail($id);

        if ($blacklist->status !== 'pending') {
            return response()->json([
                'status' => false,
                'message' => 'Request is already processed.'
            ], 422);
        }

        $blacklist->status = $request->status;

        if ($request->status === 'accepted') {
            $blacklist->block_globally = $request->block_globally;
        }

        $blacklist->save();

        return response()->json([
            'status' => true,
            'message' => 'Blacklist request ' . $request->status . ' successfully.',
            'data' => $blacklist
        ]);
    }

    public function removeBlock($id)
    {
        $blacklist = BlacklistRequest::findOrFail($id);

        if ($blacklist->status !== 'accepted') {
            return response()->json([
                'status' => false,
                'message' => 'Only accepted requests can be unblocked.'
            ], 422);
        }

        $blacklist->status = 'denied';
        $blacklist->block_globally = false;
        $blacklist->save();

        return response()->json([
            'status' => true,
            'message' => 'Blacklist block removed successfully.',
            'data' => $blacklist
        ]);
    }
}
