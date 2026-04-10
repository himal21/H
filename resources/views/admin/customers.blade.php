@extends('layouts.admin')

@section('page-title', 'Customers')
@section('breadcrumb')
<li class="breadcrumb-item active">Customers</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="brand-font">All Customers ({{ $customers->total() }})</h4>
</div>

<div class="card border-0 shadow-sm" style="border-radius:14px">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Joined</th>
                    <th>Orders</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td class="ps-4">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;background:linear-gradient(135deg,#E8000D,#FF6B00);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.8rem">
                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                            </div>
                            <span class="fw-semibold">{{ $customer->name }}</span>
                        </div>
                    </td>
                    <td class="text-muted">{{ $customer->email }}</td>
                    <td>{{ $customer->mobile ?? '—' }}</td>
                    <td class="text-muted small">{{ $customer->created_at->format('d M Y') }}</td>
                    <td><span class="badge bg-primary">{{ $customer->orders()->count() }}</span></td>
                    <td>
                        <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $customers->links() }}</div>

@endsection
