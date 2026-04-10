<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/**
 * CategoryController
 * Full CRUD for product categories (Admin only).
 */
class CategoryController extends Controller
{
    // List all categories
    public function index(Request $request)
    {
        $search     = $request->get('search');
        $categories = Category::when($search, fn($q) => $q->where('category_name', 'like', "%$search%"))
                               ->latest()->paginate(10);

        return view('admin.categories.index', compact('categories', 'search'));
    }

    // Show create form
    public function create()
    {
        return view('admin.categories.create');
    }

    // Store a new category
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name',
            'description'   => 'nullable|string|max:500',
            'status'        => 'required|in:active,inactive',
        ]);

        Category::create($request->only('category_name', 'description', 'status'));

        return redirect()->route('admin.categories.index')->with('success', 'Category added successfully.');
    }

    // Show edit form
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Update an existing category
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name,' . $category->id,
            'description'   => 'nullable|string|max:500',
            'status'        => 'required|in:active,inactive',
        ]);

        $category->update($request->only('category_name', 'description', 'status'));

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    // Delete a category
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
