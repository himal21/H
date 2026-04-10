@extends('layouts.app')
@section('title', 'Order Details | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('orders.history') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 style="font-family:'Rajdhani',sans-serif;font-weight:700;margin:0">
            Order #{{ $order->id }} Details
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius:14px">
                <div class="card-body">
                    <h6 class="mb-3" style="font-family:'Rajdhani',sans-serif">Order Information</h6>
                    @php $colors = ['pending'=>'warning','confirmed'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                    <table class="table table-sm table-borderless">
                        <tr><th class="text-muted">Status</th><td><span class="badge bg-{{ $colors[$order->order_status] ?? 'secondary' }}">{{ ucfirst($order->order_status) }}</span></td></tr>
                        <tr><th class="text-muted">Payment</th><td>{{ $order->payment_method }}</td></tr>
                        <tr><th class="text-muted">Date</th><td>{{ $order->created_at->format('d M Y, h:i A') }}</td></tr>
                        <tr><th class="text-muted">Total</th><td class="fw-bold text-danger">₹{{ number_format($order->total_amount, 2) }}</td></tr>
                        <tr><th class="text-muted">Delivery To</th><td>{{ $order->shipping_address }}</td></tr>
                        @if($order->remarks)<tr><th class="text-muted">Remarks</th><td>{{ $order->remarks }}</td></tr>@endif
                    </table>

                    @if($order->payment)
                    <div class="p-3 bg-light rounded-3 mt-2">
                        <div class="small fw-bold mb-1">Payment Info</div>
                        <div class="small text-muted">Status: <span class="badge bg-{{ $order->payment->payment_status === 'completed' ? 'success' : 'warning' }} text-dark">{{ ucfirst($order->payment->payment_status) }}</span></div>
                        @if($order->payment->transaction_id)
                        <div class="small text-muted mt-1">Txn ID: {{ $order->payment->transaction_id }}</div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius:14px">
                <div class="card-header bg-white" style="border-radius:14px 14px 0 0">
                    <h6 class="mb-0" style="font-family:'Rajdhani',sans-serif">Items in this Order</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th class="ps-4">Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px">
                                            @else
                                                <div style="width:40px;height:40px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center">🏎️</div>
                                            @endif
                                            <span class="small fw-semibold">{{ $item->product->product_name ?? 'N/A' }}</span>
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
                                    <td class="fw-bold text-danger fs-5">₹{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
