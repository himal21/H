<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * HomeController
 * Handles the public-facing pages: Home, About, Contact, Product browsing by category.
 */
class HomeController extends Controller
{
    // Home page — featured products, categories
    public function index()
    {
        $featuredProducts = Product::with('category')->active()->featured()->take(8)->get();
        $categories       = Category::active()->withCount('products')->get();
        $newArrivals      = Product::with('category')->active()->latest()->take(6)->get();

        return view('home', compact('featuredProducts', 'categories', 'newArrivals'));
    }

    // About page
    public function about()
    {
        return view('about');
    }

    // Contact page
    public function contact()
    {
        return view('contact');
    }

    // Category-wise product display
    public function categoryProducts(Category $category)
    {
        if ($category->status !== 'active') {
            abort(404);
        }

        $products = Product::where('category_id', $category->id)->active()->paginate(12);

        return view('products.category', compact('category', 'products'));
    }
}
