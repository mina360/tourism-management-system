<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|min:4',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $category = Category::create($validated);

        if ($request->hasFile('image_path')) {
            try {
                $img_path = $request->file('image_path')->store('categories/images', 'public');
                $category->image_path = $img_path;
                $category->save();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'category created successfully.',
            'category' => $category
        ]);
    }

    public function edit(Request $request, $category_id)
    {
        $category = Category::findOrFail($category_id);

        $validated = $request->validate([
            'category_name' => 'nullable|string|min:4',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $category->category_name = $validated['category_name'] ?? $category->category_name;

        if ($request->hasFile('image_path')) {
            try {
                if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
                    Storage::disk('public')->delete($category->image_path);
                }
                $img_path = $request->file('image_path')->store('categories/images', 'public');
                $category->image_path = $img_path;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        $category->save();

        return response()->json([
            'message' => 'category updated successfully.',
            'category' => $category
        ]);
    }

    public function delete($category_id)
    {
        $category = Category::findOrFail($category_id);

        if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
            Storage::disk('public')->delete($category->image_path);
        }

        $deleted = $category->delete();

        if (! $deleted) {
            return response()->json([
                'error' => 'Failed to delete category.'
            ], 500);
        }

        return response()->json([
            'message' => 'category deleted successfully.'
        ]);
    }
}
