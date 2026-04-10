<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;

/**
 * OrderController
 * Handles checkout flow, order history for customers, and order management for admin.
 */
class OrderController extends Controller
{
    // ---- CUSTOMER METHODS ----

    // Show checkout page
    public function checkout()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Please add products before checkout.');
        }

        $total = $carts->sum(fn($cart) => $cart->quantity * $cart->product->price);
        $user  = auth()->user();

        return view('orders.checkout', compact('carts', 'total', 'user'));
    }

    // Place the order (process checkout)
    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:500',
            'payment_method'   => 'required|in:COD,Online',
            'remarks'          => 'nullable|string|max:300',
        ]);

        $carts = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        // Calculate total
        $total = $carts->sum(fn($cart) => $cart->quantity * $cart->product->price);

        // Create order
        $order = Order::create([
            'user_id'          => auth()->id(),
            'total_amount'     => $total,
            'order_status'     => 'pending',
            'payment_method'   => $request->payment_method,
            'shipping_address' => $request->shipping_address,
            'remarks'          => $request->remarks,
        ]);

        // Create order items and reduce stock
        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cart->product_id,
                'quantity'   => $cart->quantity,
                'price'      => $cart->product->price,
                'subtotal'   => $cart->quantity * $cart->product->price,
            ]);

            // Reduce product stock
            $cart->product->decrement('stock', $cart->quantity);
        }

        // Create payment record
        Payment::create([
            'order_id'       => $order->id,
            'amount'         => $total,
            'payment_status' => $request->payment_method === 'COD' ? 'pending' : 'completed',
            'transaction_id' => $request->payment_method === 'Online' ? 'TXN-' . strtoupper(uniqid()) : null,
        ]);

        // Clear cart
        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.success', $order->id)->with('success', 'Order placed successfully!');
    }

    // Order success page
    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        $order->load('orderItems.product', 'payment');
        return view('orders.success', compact('order'));
    }

    // Customer order history
    public function history()
    {
        $orders = auth()->user()->orders()->with('orderItems.product')->latest()->paginate(10);
        return view('orders.history', compact('orders'));
    }

    // Customer: View single order details
    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        $order->load('orderItems.product', 'payment');
        return view('orders.show', compact('order'));
    }

    // ---- ADMIN METHODS ----

    // Admin: View all orders with filters
    public function adminIndex(Request $request)
    {
        $search  = $request->get('search');
        $status  = $request->get('status');

        $orders = Order::with('user')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%$search%")
                                                   ->orWhere('email', 'like', "%$search%"))
                  ->orWhere('id', $search);
            })
            ->when($status, fn($q) => $q->where('order_status', $status))
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders', 'search', 'status'));
    }

    // Admin: View a single order
    public function adminShow(Order $order)
    {
        $order->load('user', 'orderItems.product', 'payment');
        return view('admin.orders.show', compact('order'));
    }

    // Admin: Update order status
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order->update(['order_status' => $request->order_status]);

        return back()->with('success', 'Order status updated to "' . ucfirst($request->order_status) . '".');
    }
}
