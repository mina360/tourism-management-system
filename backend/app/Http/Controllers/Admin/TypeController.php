<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string'
        ]);

        $type = Type::create($validated);

        return response()->json([
            'message' => 'type created successfully',
            'type' => $type
        ]);
    }

    public function delete($type_id)
    {
        $type = Type::findOrFail($type_id);
        $type->delete();

        return response()->json([
            'message' => 'type deleted successfully',
        ]);
    }

    public function viewAll()
    {
        return response()->json([
            'message' => 'types retrieved successfully',
            'types' => Type::all()
        ]);
    }
    public function viewType($type_id) {
        return response()->json([
            'type' => Type::findOrFail($type_id)
        ]);
    }
}
