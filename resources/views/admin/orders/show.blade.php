@extends('layouts.admin')

@section('page-title', 'Order Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
<li class="breadcrumb-item active">#{{ $order->id }}</li>
@endsection

@section('content')

<div class="row g-4">
    {{-- Order Summary Card --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm" style="border-radius:14px">
            <div class="card-header bg-white py-3" style="border-bottom:2px solid #f0f0f0;border-radius:14px 14px 0 0">
                <h5 class="mb-0 brand-font">Order #{{ $order->id }}</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><th class="text-muted">Customer</th><td>{{ $order->user->name }}</td></tr>
                    <tr><th class="text-muted">Email</th><td>{{ $order->user->email }}</td></tr>
                    <tr><th class="text-muted">Mobile</th><td>{{ $order->user->mobile ?? '—' }}</td></tr>
                    <tr><th class="text-muted">Shipping Address</th><td>{{ $order->shipping_address }}</td></tr>
                    <tr><th class="text-muted">Payment Method</th><td>{{ $order->payment_method }}</td></tr>
                    <tr><th class="text-muted">Order Date</th><td>{{ $order->created_at->format('d M Y, h:i A') }}</td></tr>
                    <tr><th class="text-muted">Total Amount</th><td class="fw-bold text-danger fs-5">₹{{ number_format($order->total_amount, 2) }}</td></tr>
                    <tr><th class="text-muted">Remarks</th><td>{{ $order->remarks ?? '—' }}</td></tr>
                </table>

                {{-- Update Status Form --}}
                <div class="mt-3 p-3 bg-light rounded-3">
                    <h6 class="brand-font mb-3">Update Order Status</h6>
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PUT')
                        <div class="d-flex gap-2">
                            <select name="order_status" id="order_status" class="form-select">
                                @foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->order_status === $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                                @endforeach
                            </select>
                            <button type="submit" id="updateStatus" class="btn btn-hw btn-sm px-3">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Payment Info --}}
        @if($order->payment)
        <div class="card border-0 shadow-sm mt-3" style="border-radius:14px">
            <div class="card-header bg-white py-2" style="border-radius:14px 14px 0 0">
                <h6 class="mb-0 brand-font">Payment Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th class="text-muted">Status</th>
                        <td><span class="badge bg-{{ $order->payment->payment_status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($order->payment->payment_status) }}</span></td>
                    </tr>
                    <tr><th class="text-muted">Transaction ID</th><td>{{ $order->payment->transaction_id ?? 'COD' }}</td></tr>
                    <tr><th class="text-muted">Amount</th><td class="fw-bold">₹{{ number_format($order->payment->amount, 2) }}</td></tr>
                </table>
            </div>
        </div>
        @endif
    </div>

    {{-- Order Items --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm" style="border-radius:14px">
            <div class="card-header bg-white py-3" style="border-radius:14px 14px 0 0">
                <h5 class="mb-0 brand-font">Order Items ({{ $order->orderItems->count() }})</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th class="ps-4">Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px">
                                        @else
                                            <div style="width:40px;height:40px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center">🏎️</div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold small">{{ $item->product->product_name ?? 'Deleted Product' }}</div>
                                            <div class="text-muted" style="font-size:0.75rem">{{ $item->product->model_code ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="fw-bold text-danger">₹{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-top">
                                <td colspan="3" class="text-end fw-bold">Total:</td>
                                <td class="fw-bold fs-5 text-danger">₹{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Orders
    </a>
</div>

@endsection
