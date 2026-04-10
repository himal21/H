@extends('layouts.app')
@section('title', 'Checkout | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <h2 style="font-family:'Rajdhani',sans-serif;font-weight:700">
        <i class="fas fa-credit-card text-danger me-2"></i>Checkout
    </h2>

    <div class="row g-4 mt-1">

        {{-- ── Checkout Form ── --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius:14px">
                <div class="card-header bg-white py-3" style="border-bottom:2px solid #f0f0f0;border-radius:14px 14px 0 0">
                    <h6 class="mb-0 brand-font"><i class="fas fa-shipping-fast text-danger me-2"></i>Delivery Information</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('orders.place') }}" id="checkoutForm">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="text" class="form-control" value="{{ $user->email }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shipping Address <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" id="shipping_address"
                                class="form-control @error('shipping_address') is-invalid @enderror"
                                rows="3" placeholder="Enter your full delivery address..." required>{{ old('shipping_address', $user->address) }}</textarea>
                            @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="cod" value="COD" checked>
                                    <label class="btn btn-outline-secondary w-100 py-2" for="cod">
                                        <i class="fas fa-money-bill-wave me-2"></i>Cash on Delivery
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="online" value="Online">
                                    <label class="btn btn-outline-secondary w-100 py-2" for="online">
                                        <i class="fas fa-credit-card me-2"></i>Online Payment
                                    </label>
                                </div>
                            </div>
                            @error('payment_method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Special Remarks (Optional)</label>
                            <textarea name="remarks" id="remarks" class="form-control" rows="2"
                                placeholder="Any special delivery instructions...">{{ old('remarks') }}</textarea>
                        </div>

                        <button type="submit" id="placeOrder" class="btn btn-hw-primary w-100 btn-lg py-2">
                            <i class="fas fa-check-circle me-2"></i>Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── Order Summary ── --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius:14px;position:sticky;top:80px">
                <div class="card-header bg-white py-3" style="border-radius:14px 14px 0 0">
                    <h6 class="mb-0 brand-font">
                        <i class="fas fa-shopping-bag text-danger me-2"></i>Your Items ({{ $carts->count() }})
                    </h6>
                </div>
                <div class="card-body p-0">
                    @foreach($carts as $cart)
                    <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                        @if($cart->product->image)
                            <img src="{{ asset('storage/' . $cart->product->image) }}" style="width:50px;height:50px;object-fit:cover;border-radius:10px" alt="">
                        @else
                            <div style="width:50px;height:50px;background:#f0f0f0;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem">🏎️</div>
                        @endif
                        <div class="flex-fill">
                            <div class="small fw-semibold">{{ Str::limit($cart->product->product_name, 30) }}</div>
                            <div class="text-muted" style="font-size:0.75rem">Qty: {{ $cart->quantity }}</div>
                        </div>
                        <div class="fw-bold text-danger small">₹{{ number_format($cart->quantity * $cart->product->price, 2) }}</div>
                    </div>
                    @endforeach

                    <div class="p-3">
                        <table class="table table-borderless table-sm mb-0">
                            <tr><td class="text-muted">Subtotal</td><td class="text-end">₹{{ number_format($total, 2) }}</td></tr>
                            <tr><td class="text-muted">Shipping</td><td class="text-end text-success">{{ $total >= 999 ? 'FREE' : '₹50.00' }}</td></tr>
                            <tr class="border-top">
                                <td class="fw-bold fs-5">Grand Total</td>
                                <td class="text-end fw-bold fs-5 text-danger">₹{{ number_format($total >= 999 ? $total : $total + 50, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
