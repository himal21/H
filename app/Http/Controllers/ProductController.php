<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ProductController
 * Full CRUD for Hot Wheels products (Admin and Customer views).
 */
class ProductController extends Controller
{
    // ---- ADMIN METHODS ----

    // Admin: List all products with search and pagination
    public function adminIndex(Request $request)
    {
        $search   = $request->get('search');
        $category = $request->get('category');

        $products = Product::with('category')
            ->when($search, fn($q) => $q->where('product_name', 'like', "%$search%")
                                        ->orWhere('model_code', 'like', "%$search%"))
            ->when($category, fn($q) => $q->where('category_id', $category))
            ->latest()
            ->paginate(10);

        $categories = Category::active()->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'category'));
    }

    // Admin: Show create form
    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.products.create', compact('categories'));
    }

    // Admin: Store a new product
    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'brand'        => 'nullable|string|max:100',
            'model_code'   => 'nullable|string|max:50',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured'  => 'nullable|boolean',
            'status'       => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;

        // Upload product image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully.');
    }

    // Admin: Show edit form
    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Admin: Update product
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'brand'        => 'nullable|string|max:100',
            'model_code'   => 'nullable|string|max:50',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured'  => 'nullable|boolean',
            'status'       => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;

        // Upload new image if provided
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    // Admin: Delete product
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    // ---- CUSTOMER / PUBLIC METHODS ----

    // Public: Show all active products with search/filter
    public function index(Request $request)
    {
        $search     = $request->get('search');
        $categoryId = $request->get('category');
        $sortBy     = $request->get('sort', 'latest');

        $query = Product::with('category')->active();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%$search%")
                  ->orWhere('brand', 'like', "%$search%")
                  ->orWhere('model_code', 'like', "%$search%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($sortBy === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sortBy === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products   = $query->paginate(12);
        $categories = Category::active()->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'sortBy'));
    }

    // Public: Show product details
    public function show(Product $product)
    {
        if ($product->status !== 'active') {
            abort(404);
        }
        $related = Product::where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->active()
                          ->take(4)
                          ->get();

        return view('products.show', compact('product', 'related'));
    }
}
