@extends('layouts.app')
@section('title', 'My Orders | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <h2 style="font-family:'Rajdhani',sans-serif;font-weight:700">
        <i class="fas fa-receipt text-danger me-2"></i>My Order History
    </h2>

    @if($orders->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:4rem">📦</div>
        <h5 class="mt-3 text-muted">You haven't placed any orders yet.</h5>
        <a href="{{ route('products.index') }}" class="btn btn-hw-primary mt-3">Shop Now</a>
    </div>
    @else
    <div class="mt-4">
        @foreach($orders as $order)
        @php $colors = ['pending'=>'warning','confirmed'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
        <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
            <div class="card-header d-flex justify-content-between align-items-center bg-white py-3" style="border-radius:14px 14px 0 0">
                <div>
                    <span class="fw-bold" style="font-family:'Rajdhani',sans-serif">Order #{{ $order->id }}</span>
                    <span class="text-muted small ms-3">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-{{ $colors[$order->order_status] ?? 'secondary' }}">{{ ucfirst($order->order_status) }}</span>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-eye me-1"></i>Details
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($order->orderItems->take(3) as $item)
                            <div class="d-flex align-items-center gap-2 p-2 bg-light rounded-3">
                                @if($item->product && $item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" style="width:35px;height:35px;object-fit:cover;border-radius:8px" alt="">
                                @else
                                    <div style="width:35px;height:35px;background:#ddd;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1rem">🏎️</div>
                                @endif
                                <div>
                                    <div class="small fw-semibold">{{ Str::limit($item->product->product_name ?? 'N/A', 25) }}</div>
                                    <div class="text-muted" style="font-size:0.7rem">× {{ $item->quantity }}</div>
                                </div>
                            </div>
                            @endforeach
                            @if($order->orderItems->count() > 3)
                                <div class="p-2 bg-light rounded-3 d-flex align-items-center">
                                    <span class="text-muted small">+{{ $order->orderItems->count() - 3 }} more</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="text-muted small">Total Amount</div>
                        <div class="fw-bold text-danger fs-4" style="font-family:'Rajdhani',sans-serif">₹{{ number_format($order->total_amount, 2) }}</div>
                        <div class="small text-muted">{{ $order->payment_method }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
