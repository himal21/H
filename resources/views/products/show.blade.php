@extends('layouts.app')
@section('title', $product->product_name . ' | Hot Wheels Store')
@section('content')

<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item active">{{ $product->product_name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Product Image --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius:18px">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}"
                        class="w-100" style="max-height:400px;object-fit:cover">
                @else
                    <div style="height:350px;background:linear-gradient(135deg,#f5f5f5,#e0e0e0);display:flex;align-items:center;justify-content:center;font-size:7rem">🏎️</div>
                @endif
            </div>
            @if($product->is_featured)
            <div class="text-center mt-2">
                <span class="badge-featured px-3 py-2"><i class="fas fa-star me-1"></i>Featured Product</span>
            </div>
            @endif
        </div>

        {{-- Product Details --}}
        <div class="col-md-7">
            <span class="badge bg-secondary mb-2">{{ $product->category->category_name ?? '' }}</span>
            <h1 style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700">{{ $product->product_name }}</h1>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="price-tag" style="font-size:2rem">₹{{ number_format($product->price, 2) }}</div>
                @if($product->stock > 5)
                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>In Stock</span>
                @elseif($product->stock > 0)
                    <span class="badge bg-warning text-dark">Only {{ $product->stock }} left!</span>
                @else
                    <span class="badge bg-danger">Out of Stock</span>
                @endif
            </div>

            <table class="table table-borderless table-sm mb-3" style="max-width:400px">
                <tr><td class="text-muted fw-semibold">Brand:</td><td>{{ $product->brand }}</td></tr>
                <tr><td class="text-muted fw-semibold">Model Code:</td><td>{{ $product->model_code ?? '—' }}</td></tr>
                <tr><td class="text-muted fw-semibold">Category:</td><td>{{ $product->category->category_name ?? '—' }}</td></tr>
                <tr><td class="text-muted fw-semibold">Stock:</td><td>{{ $product->stock }} units</td></tr>
            </table>

            @if($product->description)
            <div class="mb-4">
                <h6 class="fw-bold mb-2">About this product</h6>
                <p class="text-muted">{{ $product->description }}</p>
            </div>
            @endif

            @auth
                @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add') }}" class="d-flex align-items-center gap-3 mb-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div style="max-width:100px">
                        <label class="form-label small fw-semibold mb-1">Quantity</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}">
                    </div>
                    <div class="align-self-end">
                        <button type="submit" id="addToCart" class="btn btn-hw-primary btn-lg px-4">
                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>This product is currently out of stock.</div>
                @endif
            @else
            <a href="{{ route('login') }}" class="btn btn-hw-primary btn-lg px-4">
                <i class="fas fa-sign-in-alt me-2"></i>Login to Add to Cart
            </a>
            @endauth

            <div class="d-flex gap-3 mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Products
                </a>
            </div>

            <div class="mt-4 p-3 bg-light rounded-3 d-flex gap-4">
                <div class="small text-muted"><i class="fas fa-truck text-danger me-2"></i>Fast Delivery</div>
                <div class="small text-muted"><i class="fas fa-shield-alt text-danger me-2"></i>100% Authentic</div>
                <div class="small text-muted"><i class="fas fa-undo text-danger me-2"></i>Easy Returns</div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($related->isNotEmpty())
    <section class="mt-5">
        <h4 style="font-family:'Rajdhani',sans-serif;font-weight:700">Related Products</h4>
        <hr>
        <div class="row g-3 mt-1">
            @foreach($related as $rp)
            <div class="col-6 col-md-3">
                <div class="card product-card">
                    @if($rp->image)
                        <img src="{{ asset('storage/' . $rp->image) }}" class="card-img-top" alt="{{ $rp->product_name }}" style="height:150px;object-fit:cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center" style="height:150px;background:#f5f5f5;font-size:2.5rem">🏎️</div>
                    @endif
                    <div class="card-body p-2">
                        <p class="small fw-semibold mb-1">{{ Str::limit($rp->product_name, 30) }}</p>
                        <div class="price-tag" style="font-size:0.95rem">₹{{ number_format($rp->price, 2) }}</div>
                        <a href="{{ route('products.show', $rp) }}" class="btn btn-outline-danger btn-sm mt-2 w-100" style="font-size:0.75rem">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
