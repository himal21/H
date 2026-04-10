@extends('layouts.app')
@section('title', 'Order Confirmed! | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg" style="border-radius:18px;overflow:hidden">
                <div style="background:linear-gradient(135deg,#28a745,#20c997);padding:40px;text-align:center">
                    <div style="font-size:4rem;animation:bounce 1s infinite">✅</div>
                    <h2 style="font-family:'Rajdhani',sans-serif;color:#fff;font-weight:700;margin-top:15px">
                        Order Placed Successfully!
                    </h2>
                    <p style="color:rgba(255,255,255,0.85)">Thank you for shopping at Hot Wheels Store!</p>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="text-muted small">Order ID</div>
                                <div class="fw-bold fs-4" style="font-family:'Rajdhani',sans-serif">#{{ $order->id }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="text-muted small">Order Status</div>
                                <span class="badge bg-warning text-dark fs-6">{{ ucfirst($order->order_status) }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="text-muted small">Payment Method</div>
                                <div class="fw-semibold">{{ $order->payment_method }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="text-muted small">Grand Total</div>
                                <div class="fw-bold text-danger fs-4">₹{{ number_format($order->total_amount, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <h6 style="font-family:'Rajdhani',sans-serif;font-weight:700">Order Items</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->product_name ?? 'N/A' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹{{ number_format($item->price, 2) }}</td>
                                    <td class="fw-bold text-danger">₹{{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="text-muted small mb-1">Delivery Address</div>
                        <div>{{ $order->shipping_address }}</div>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="{{ route('orders.history') }}" class="btn btn-hw-primary px-4">
                            <i class="fas fa-receipt me-2"></i>View My Orders
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
@keyframes bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
</style>
@endpush
@endsection
