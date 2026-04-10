@extends('layouts.app')
@section('title', $category->category_name . ' | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <div class="mb-4">
        <h2 style="font-family:'Rajdhani',sans-serif;font-weight:700">
            <i class="fas fa-car text-danger me-2"></i>{{ $category->category_name }}
        </h2>
        <p class="text-muted">{{ $category->description }}</p>
    </div>

    @if($products->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:4rem">🏎️</div>
        <h5 class="mt-3 text-muted">No products in this category yet.</h5>
        <a href="{{ route('products.index') }}" class="btn btn-hw-primary mt-3">Browse All Products</a>
    </div>
    @else
    <div class="row g-3">
        @foreach($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card h-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->product_name }}">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center" style="height:200px;background:#f5f5f5;font-size:3rem">🏎️</div>
                @endif
                <div class="card-body">
                    <h6 style="font-family:'Rajdhani',sans-serif">{{ $product->product_name }}</h6>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="price-tag">₹{{ number_format($product->price, 2) }}</span>
                        <span class="{{ $product->stock > 0 ? 'stock-ok' : 'stock-low' }} small">
                            {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </span>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary btn-sm flex-fill">View</a>
                        @auth
                            @if($product->stock > 0)
                            <form method="POST" action="{{ route('cart.add') }}" class="flex-fill">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn btn-hw-primary btn-sm w-100"><i class="fas fa-cart-plus"></i></button>
                            </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-hw-primary btn-sm flex-fill"><i class="fas fa-cart-plus"></i></a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
    @endif
</div>
@endsection
