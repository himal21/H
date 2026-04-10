@extends('layouts.app')
@section('title', 'All Products | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <div class="row">

        {{-- ── Left Filter Sidebar ── --}}
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius:14px;position:sticky;top:80px">
                <div class="card-body">
                    <h6 style="font-family:'Rajdhani',sans-serif;font-size:1.1rem;font-weight:700">
                        <i class="fas fa-filter text-danger me-2"></i>Filter Products
                    </h6>
                    <hr>
                    <form method="GET" id="filterForm">
                        <input type="hidden" name="search" value="{{ $search }}">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Category</label>
                            @foreach($categories as $cat)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="category" id="cat{{ $cat->id }}"
                                    value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'checked' : '' }}
                                    onchange="document.getElementById('filterForm').submit()">
                                <label class="form-check-label small" for="cat{{ $cat->id }}">{{ $cat->category_name }}</label>
                            </div>
                            @endforeach
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="radio" name="category" id="catAll"
                                    value="" {{ !$categoryId ? 'checked' : '' }}
                                    onchange="document.getElementById('filterForm').submit()">
                                <label class="form-check-label small" for="catAll">All Categories</label>
                            </div>
                        </div>

                        <hr>
                        <label class="form-label small fw-semibold">Sort By</label>
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="latest" {{ $sortBy === 'latest' ? 'selected' : '' }}>Latest First</option>
                            <option value="price_asc" {{ $sortBy === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ $sortBy === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </form>

                    @if($search || $categoryId)
                    <div class="mt-3">
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-danger w-100">
                            <i class="fas fa-times me-1"></i>Clear Filters
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Products Grid ── --}}
        <div class="col-md-9">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h4 style="font-family:'Rajdhani',sans-serif;font-weight:700">
                        Hot Wheels Products
                        <span class="text-muted small fw-normal">({{ $products->total() }} found)</span>
                    </h4>
                </div>
                {{-- Search bar --}}
                <form method="GET" class="d-flex gap-2">
                    @if($categoryId)<input type="hidden" name="category" value="{{ $categoryId }}">@endif
                    @if($sortBy)<input type="hidden" name="sort" value="{{ $sortBy }}">@endif
                    <div class="input-group">
                        <input type="text" name="search" id="searchInput" class="form-control" placeholder="Search products..." value="{{ $search }}" style="min-width:200px">
                        <button class="btn btn-hw-primary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>

            @if($products->isEmpty())
            <div class="text-center py-5">
                <div style="font-size:4rem">🏎️</div>
                <h5 class="mt-3 text-muted">No products found matching your criteria.</h5>
                <a href="{{ route('products.index') }}" class="btn btn-hw-primary mt-3">View All Products</a>
            </div>
            @else
            <div class="row g-3">
                @foreach($products as $product)
                <div class="col-6 col-md-4">
                    <div class="card product-card h-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->product_name }}">
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height:200px;background:#f5f5f5;font-size:3.5rem">🏎️</div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="mb-1">
                                <span class="badge bg-secondary" style="font-size:0.68rem">{{ $product->category->category_name ?? '' }}</span>
                                @if($product->is_featured)
                                <span class="badge-featured ms-1">⭐ Featured</span>
                                @endif
                            </div>
                            <h6 class="card-title mt-1 mb-1" style="font-family:'Rajdhani',sans-serif;font-size:1rem">
                                {{ $product->product_name }}
                            </h6>
                            <div class="text-muted small mb-2">{{ $product->brand }} | {{ $product->model_code }}</div>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="price-tag">₹{{ number_format($product->price, 2) }}</span>
                                    @if($product->stock > 5)
                                        <span class="stock-ok"><i class="fas fa-check-circle me-1"></i>In Stock</span>
                                    @elseif($product->stock > 0)
                                        <span class="stock-low"><i class="fas fa-exclamation-circle me-1"></i>Only {{ $product->stock }} left</span>
                                    @else
                                        <span class="stock-low"><i class="fas fa-times-circle me-1"></i>Out of Stock</span>
                                    @endif
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary btn-sm flex-fill">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                    @auth
                                        @if($product->stock > 0)
                                        <form method="POST" action="{{ route('cart.add') }}" class="flex-fill">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button class="btn btn-hw-primary btn-sm w-100"><i class="fas fa-cart-plus"></i></button>
                                        </form>
                                        @else
                                        <button class="btn btn-secondary btn-sm flex-fill" disabled>Out of Stock</button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-hw-primary btn-sm flex-fill"><i class="fas fa-cart-plus"></i></a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $products->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
