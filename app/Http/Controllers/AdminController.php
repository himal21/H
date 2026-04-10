<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * AdminController
 * Handles the admin dashboard and statistics.
 */
class AdminController extends Controller
{
    /**
     * Admin Dashboard — shows statistics: products, categories, orders, customers, etc.
     */
    public function dashboard()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalOrders     = Order::count();
        $totalCustomers  = User::where('role', 'customer')->count();
        $pendingOrders   = Order::where('order_status', 'pending')->count();
        $deliveredOrders = Order::where('order_status', 'delivered')->count();
        $lowStockProducts = Product::where('stock', '<=', 5)->where('status', 'active')->count();
        $recentOrders    = Order::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalCategories', 'totalOrders', 'totalCustomers',
            'pendingOrders', 'deliveredOrders', 'lowStockProducts', 'recentOrders'
        ));
    }

    /**
     * View all customers.
     */
    public function customers()
    {
        $customers = User::where('role', 'customer')->latest()->paginate(15);
        return view('admin.customers', compact('customers'));
    }

    /**
     * View a specific customer's details.
     */
    public function customerDetail($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $orders   = $customer->orders()->with('orderItems')->latest()->get();
        return view('admin.customer-detail', compact('customer', 'orders'));
    }
}
