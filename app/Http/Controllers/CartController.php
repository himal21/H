<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * CartController
 * Manages shopping cart: add, update quantity, remove, view cart.
 */
class CartController extends Controller
{
    // View cart page
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();
        $total = $carts->sum(fn($cart) => $cart->quantity * $cart->product->price);
        return view('cart.index', compact('carts', 'total'));
    }

    // Add product to cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check if product is active and has stock
        if ($product->status !== 'active') {
            return back()->with('error', 'This product is not available.');
        }

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        // If product already in cart, update quantity
        $cart = Cart::where('user_id', auth()->id())
                    ->where('product_id', $request->product_id)
                    ->first();

        if ($cart) {
            $newQty = $cart->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Cannot add more than available stock.');
            }
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $request->product_id,
                'quantity'   => $request->quantity,
            ]);
        }

        return back()->with('success', '"' . $product->product_name . '" added to cart!');
    }

    // Update cart item quantity
    public function update(Request $request, Cart $cart)
    {
        // Ensure the cart belongs to logged-in user
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate(['quantity' => 'required|integer|min:1']);

        if ($request->quantity > $cart->product->stock) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated successfully.');
    }

    // Remove a cart item
    public function remove(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Item removed from cart.');
    }

    // Clear entire cart
    public function clear()
    {
        Cart::where('user_id', auth()->id())->delete();
        return back()->with('success', 'Cart cleared.');
    }

    // Return cart count (used in navbar badge)
    public static function cartCount()
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->sum('quantity');
        }
        return 0;
    }
}
