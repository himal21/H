<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * UserController
 * Manages customer dashboard and profile.
 */
class UserController extends Controller
{
    // Customer dashboard
    public function dashboard()
    {
        $user         = auth()->user();
        $cartCount    = Cart::where('user_id', $user->id)->count();
        $totalOrders  = $user->orders()->count();
        $recentOrders = $user->orders()->with('orderItems.product')->latest()->take(5)->get();
        $pendingOrders = $user->orders()->where('order_status', 'pending')->count();

        return view('user.dashboard', compact('user', 'cartCount', 'totalOrders', 'recentOrders', 'pendingOrders'));
    }

    // Show edit profile form
    public function editProfile()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }

    // Update profile
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'mobile'  => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'mobile'  => $request->mobile,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }
}
