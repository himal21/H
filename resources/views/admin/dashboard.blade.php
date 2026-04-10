@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- ── Statistics Cards ── --}}
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(232,0,13,0.1)">
                    <i class="fas fa-car" style="color:#E8000D"></i>
                </div>
                <div>
                    <div class="stat-value" style="color:#E8000D">{{ $totalProducts }}</div>
                    <div class="text-muted small">Total Products</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(255,107,0,0.1)">
                    <i class="fas fa-tags" style="color:#FF6B00"></i>
                </div>
                <div>
                    <div class="stat-value" style="color:#FF6B00">{{ $totalCategories }}</div>
                    <div class="text-muted small">Categories</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(40,167,69,0.1)">
                    <i class="fas fa-shopping-bag" style="color:#28a745"></i>
                </div>
                <div>
                    <div class="stat-value" style="color:#28a745">{{ $totalOrders }}</div>
                    <div class="text-muted small">Total Orders</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(23,162,184,0.1)">
                    <i class="fas fa-users" style="color:#17a2b8"></i>
                </div>
                <div>
                    <div class="stat-value" style="color:#17a2b8">{{ $totalCustomers }}</div>
                    <div class="text-muted small">Customers</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Secondary Stats ── --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center" style="border-left:4px solid #ffc107">
            <div class="stat-value" style="color:#ffc107">{{ $pendingOrders }}</div>
            <div class="text-muted small">Pending Orders</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center" style="border-left:4px solid #28a745">
            <div class="stat-value" style="color:#28a745">{{ $deliveredOrders }}</div>
            <div class="text-muted small">Delivered Orders</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center" style="border-left:4px solid #dc3545">
            <div class="stat-value" style="color:#dc3545">{{ $lowStockProducts }}</div>
            <div class="text-muted small">Low Stock Products</div>
        </div>
    </div>
</div>

{{-- ── Quick Actions ── --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-hw">
                <i class="fas fa-plus me-2"></i>Add Product
            </a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-warning">
                <i class="fas fa-plus me-2"></i>Add Category
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-success">
                <i class="fas fa-list me-2"></i>View All Orders
            </a>
            <a href="{{ route('admin.customers') }}" class="btn btn-outline-info">
                <i class="fas fa-users me-2"></i>View Customers
            </a>
        </div>
    </div>
</div>

{{-- ── Recent Orders ── --}}
<div class="card border-0 shadow-sm" style="border-radius:14px">
    <div class="card-header d-flex justify-content-between align-items-center bg-white" style="border-radius:14px 14px 0 0;border-bottom:2px solid #f0f0f0">
        <h5 class="mb-0 brand-font">Recent Orders</h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-hw">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                        <td class="fw-semibold text-danger">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending'   => 'warning',
                                    'confirmed' => 'info',
                                    'shipped'   => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger',
                                ];
                                $color = $statusColors[$order->order_status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ ucfirst($order->order_status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No orders yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
