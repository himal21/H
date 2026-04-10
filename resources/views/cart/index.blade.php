@extends('layouts.app')
@section('title', 'Shopping Cart | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <h2 style="font-family:'Rajdhani',sans-serif;font-weight:700">
        <i class="fas fa-shopping-cart text-danger me-2"></i>Shopping Cart
    </h2>

    @if($carts->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:5rem">🛒</div>
        <h5 class="mt-3 text-muted">Your cart is empty!</h5>
        <p class="text-muted">Add some Hot Wheels products to get started.</p>
        <a href="{{ route('products.index') }}" class="btn btn-hw-primary mt-3 btn-lg px-4">
            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
        </a>
    </div>
    @else
    <div class="row g-4 mt-1">

        {{-- ── Cart Items ── --}}
        <div class="col-md-8">
            @foreach($carts as $cart)
            <div class="card border-0 shadow-sm mb-3" style="border-radius:14px">
                <div class="card-body">
                    <div class="row align-items-center g-3">
                        <div class="col-auto">
                            @if($cart->product->image)
                                <img src="{{ asset('storage/' . $cart->product->image) }}" alt="" style="width:75px;height:75px;object-fit:cover;border-radius:12px">
                            @else
                                <div style="width:75px;height:75px;background:#f0f0f0;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:2rem">🏎️</div>
                            @endif
                        </div>
                        <div class="col">
                            <h6 style="font-family:'Rajdhani',sans-serif;font-size:1.05rem">{{ $cart->product->product_name }}</h6>
                            <div class="text-muted small">{{ $cart->product->brand }} | {{ $cart->product->model_code }}</div>
                            <div class="price-tag">₹{{ number_format($cart->product->price, 2) }}</div>
                        </div>
                        <div class="col-md-3">
                            <form method="POST" action="{{ route('cart.update', $cart) }}" class="d-flex align-items-center gap-2">
                                @csrf @method('PUT')
                                <input type="number" name="quantity" id="qty_{{ $cart->id }}"
                                    class="form-control form-control-sm text-center"
                                    value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock }}" style="width:70px">
                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Update">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </form>
                        </div>
                        <div class="col-md-2 text-end">
                            <div class="fw-bold text-danger fs-5">₹{{ number_format($cart->quantity * $cart->product->price, 2) }}</div>
                            <form method="POST" action="{{ route('cart.remove', $cart) }}" onsubmit="return confirm('Remove this item?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger mt-1"><i class="fas fa-trash me-1"></i>Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="d-flex justify-content-between">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                </a>
                <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Clear entire cart?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger"><i class="fas fa-trash me-2"></i>Clear Cart</button>
                </form>
            </div>
        </div>

        {{-- ── Order Summary ── --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius:14px;position:sticky;top:80px">
                <div class="card-header bg-white py-3" style="border-bottom:2px solid #f0f0f0;border-radius:14px 14px 0 0">
                    <h6 class="mb-0" style="font-family:'Rajdhani',sans-serif;font-weight:700">Order Summary</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr><td class="text-muted">Items ({{ $carts->sum('quantity') }})</td><td class="text-end">₹{{ number_format($total, 2) }}</td></tr>
                        <tr><td class="text-muted">Shipping</td><td class="text-end text-success">{{ $total >= 999 ? 'FREE' : '₹50' }}</td></tr>
                        <tr class="border-top"><td class="fw-bold">Total</td><td class="text-end fw-bold text-danger fs-5">₹{{ number_format($total >= 999 ? $total : $total + 50, 2) }}</td></tr>
                    </table>

                    @if($total >= 999)
                    <div class="alert alert-success py-2 border-0 mb-3" style="font-size:0.8rem">
                        <i class="fas fa-truck me-2"></i>You qualify for FREE delivery!
                    </div>
                    @endif

                    <a href="{{ route('orders.checkout') }}" id="proceedCheckout" class="btn btn-hw-primary w-100 py-2 btn-lg">
                        <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
