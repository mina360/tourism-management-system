<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Category;

class ViewCategoryController extends Controller
{
    public function viewCategories () {

        $categories = Category::withCount('trips')->get();

        return response()->json([
            'message' => 'categories retreived successfully',
            'categories' => $categories
        ]);
    }

    public function viewCategory($cat_id) {
        return response()->json([
            'category' => Category::findOrFail($cat_id)
        ]);
    }

}
