@extends('layouts.admin')

@section('page-title', 'Orders')
@section('breadcrumb')
<li class="breadcrumb-item active">Orders</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="brand-font">All Orders ({{ $orders->total() }})</h4>
</div>

{{-- Filter --}}
<form method="GET" class="mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Search by customer name or order ID..." value="{{ $search }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-hw w-100"><i class="fas fa-search me-1"></i>Filter</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm" style="border-radius:14px">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#Order</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                @php
                    $colors = ['pending'=>'warning','confirmed'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
                    $c = $colors[$order->order_status] ?? 'secondary';
                @endphp
                <tr>
                    <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $order->user->name ?? 'N/A' }}</div>
                        <div class="text-muted small">{{ $order->user->email ?? '' }}</div>
                    </td>
                    <td class="fw-bold text-danger">₹{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->payment_method }}</td>
                    <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $c }}">{{ ucfirst($order->order_status) }}</span></td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $orders->withQueryString()->links() }}</div>

@endsection
