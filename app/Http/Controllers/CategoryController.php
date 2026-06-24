<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('tickets')->get();

        return response()->json([
            'data' => $categories
        ]);
    }

    public function store(Request $request)
    {
        // FIX Bug #6: Removed redundant admin role check here (already handled by 'admin' middleware)

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        $category = Category::create($validated);

        return response()->json([
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    public function update(Request $request, $id)
    {
        // FIX Bug #6: Removed redundant admin role check here (already handled by 'admin' middleware)

        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'color' => 'sometimes|string|max:7',
            'active' => 'sometimes|boolean',
        ]);

        $category->update($validated);

        return response()->json([
            'message' => 'Category updated successfully',
            'data' => $category
        ]);
    }

    public function destroy(Request $request, $id)
    {
        // FIX Bug #6: Removed redundant admin role check here (already handled by 'admin' middleware)

        $category = Category::findOrFail($id);

        // FIX Bug #4: Prevent deletion if category is still being used by tickets
        if ($category->tickets()->exists()) {
            return response()->json([
                'message' => 'Cannot delete category because it is still used by tickets.'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully'
        ]);
    }
}
