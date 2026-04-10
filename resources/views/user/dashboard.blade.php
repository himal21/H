@extends('layouts.app')
@section('title', 'My Dashboard | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <h2 style="font-family:'Rajdhani',sans-serif;font-weight:700">
        <i class="fas fa-tachometer-alt text-danger me-2"></i>My Dashboard
    </h2>
    <p class="text-muted">Welcome back, <strong>{{ $user->name }}</strong>! 🏎️</p>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="border-radius:14px;padding:20px">
                <div style="font-size:2.5rem;margin-bottom:8px">🛒</div>
                <div style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#E8000D">{{ $cartCount }}</div>
                <div class="text-muted small">Items in Cart</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="border-radius:14px;padding:20px">
                <div style="font-size:2.5rem;margin-bottom:8px">📦</div>
                <div style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#17a2b8">{{ $totalOrders }}</div>
                <div class="text-muted small">Total Orders</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="border-radius:14px;padding:20px">
                <div style="font-size:2.5rem;margin-bottom:8px">⏳</div>
                <div style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#ffc107">{{ $pendingOrders }}</div>
                <div class="text-muted small">Pending Orders</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="border-radius:14px;padding:20px">
                <div style="font-size:2.5rem;margin-bottom:8px">🏆</div>
                <div style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#28a745">{{ $totalOrders - $pendingOrders }}</div>
                <div class="text-muted small">Completed</div>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-hw-primary"><i class="fas fa-shopping-bag me-2"></i>Shop Products</a>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-danger"><i class="fas fa-shopping-cart me-2"></i>View Cart</a>
                <a href="{{ route('orders.history') }}" class="btn btn-outline-secondary"><i class="fas fa-receipt me-2"></i>My Orders</a>
                <a href="{{ route('user.profile') }}" class="btn btn-outline-secondary"><i class="fas fa-user me-2"></i>Profile</a>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="card border-0 shadow-sm" style="border-radius:14px">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius:14px 14px 0 0">
            <h6 class="mb-0 brand-font">Recent Orders</h6>
            <a href="{{ route('orders.history') }}" class="btn btn-sm btn-outline-danger">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="ps-4">#</th><th>Items</th><th>Amount</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        @php $colors = ['pending'=>'warning','confirmed'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                            <td>{{ $order->orderItems->count() }} items</td>
                            <td class="text-danger fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                            <td><span class="badge bg-{{ $colors[$order->order_status] ?? 'secondary' }}">{{ ucfirst($order->order_status) }}</span></td>
                            <td><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No orders yet. <a href="{{ route('products.index') }}">Start shopping!</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
