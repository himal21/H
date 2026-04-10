@extends('layouts.admin')

@section('page-title', 'Customer Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.customers') }}">Customers</a></li>
<li class="breadcrumb-item active">{{ $customer->name }}</li>
@endsection

@section('content')

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center" style="border-radius:14px">
            <div class="card-body p-4">
                <div style="width:80px;height:80px;background:linear-gradient(135deg,#E8000D,#FF6B00);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:2rem;font-weight:700;margin:0 auto 15px">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <h5 class="brand-font">{{ $customer->name }}</h5>
                <p class="text-muted small">{{ $customer->email }}</p>
                <div class="text-start mt-3">
                    <p class="small"><i class="fas fa-phone text-danger me-2"></i>{{ $customer->mobile ?? 'Not provided' }}</p>
                    <p class="small"><i class="fas fa-map-marker-alt text-danger me-2"></i>{{ $customer->address ?? 'Not provided' }}</p>
                    <p class="small"><i class="fas fa-calendar text-danger me-2"></i>Joined {{ $customer->created_at->format('d M Y') }}</p>
                </div>
                <div class="mt-3 p-3 bg-light rounded-3">
                    <div class="row text-center">
                        <div class="col"><div class="fw-bold text-danger">{{ $orders->count() }}</div><div class="text-muted" style="font-size:0.75rem">Total Orders</div></div>
                        <div class="col"><div class="fw-bold text-success">₹{{ number_format($orders->sum('total_amount'), 0) }}</div><div class="text-muted" style="font-size:0.75rem">Total Spent</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:14px">
            <div class="card-header bg-white py-3" style="border-radius:14px 14px 0 0">
                <h6 class="mb-0 brand-font">Order History</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th class="ps-4">#</th><th>Items</th><th>Amount</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            @php $colors = ['pending'=>'warning','confirmed'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                                <td>{{ $order->orderItems->count() }} items</td>
                                <td class="text-danger fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                                <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                                <td><span class="badge bg-{{ $colors[$order->order_status] ?? 'secondary' }}">{{ ucfirst($order->order_status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No orders placed.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.customers') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>

@endsection
