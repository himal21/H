@extends('layouts.app')

@section('title', 'Hot Wheels Online Store - Shop Die-Cast Cars & Track Sets')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #0D0D0D 0%, #1A1A2E 50%, #2D0000 100%);
        min-height: 520px;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(232,0,13,0.15) 0%, transparent 70%);
        top: -200px; right: -100px;
        border-radius: 50%;
    }

    .hero-title {
        font-family: 'Rajdhani', sans-serif;
        font-size: 3.5rem;
        font-weight: 700;
        color: #fff;
        line-height: 1.1;
    }

    .hero-title .accent { color: #FFD700; }

    .hero-title .red { color: #E8000D; }

    .category-card {
        background: #fff;
        border-radius: 16px;
        padding: 22px;
        text-align: center;
        border: none;
        box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        transition: all 0.3s;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(232,0,13,0.15);
        color: inherit;
    }

    .category-icon {
        width: 60px; height: 60px;
        background: linear-gradient(135deg, #E8000D, #FF6B00);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 1.5rem;
        color: #fff;
    }

    .section-title {
        font-family: 'Rajdhani', sans-serif;
        font-size: 2rem;
        font-weight: 700;
        position: relative;
    }

    .section-title::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background: linear-gradient(135deg, #E8000D, #FF6B00);
        margin-top: 6px;
        border-radius: 2px;
    }

    .counter-section {
        background: linear-gradient(135deg, #E8000D, #FF6B00);
        padding: 50px 0;
    }

    .counter-item { text-align: center; }
    .counter-number {
        font-family: 'Rajdhani', sans-serif;
        font-size: 2.8rem;
        font-weight: 700;
        color: #fff;
    }
    .counter-label { color: rgba(255,255,255,0.85); font-size: 0.9rem; }
</style>
@endpush

@section('content')

{{-- ── Hero Section ── --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 fade-in">
                <h1 class="hero-title">
                    <span class="red">HOT WHEELS</span><br>
                    Online <span class="accent">Store</span>
                </h1>
                <p class="text-white-50 mt-3 mb-4 fs-5">
                    Explore the world's most iconic die-cast cars, thrilling track sets, and premium collector editions. Start your collection today!
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-hw-primary btn-lg px-4">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-info-circle me-2"></i>Learn More
                    </a>
                </div>
                <div class="d-flex gap-4 mt-4">
                    <div class="text-white-50 small"><i class="fas fa-truck me-1" style="color:#FFD700"></i> Free Delivery on ₹999+</div>
                    <div class="text-white-50 small"><i class="fas fa-shield-alt me-1" style="color:#FFD700"></i> 100% Authentic Products</div>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div style="font-size: 10rem; filter: drop-shadow(0 0 40px rgba(232,0,13,0.5));">🏎️</div>
            </div>
        </div>
    </div>
</section>

{{-- ── Categories ── --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="section-title">Shop by Category</h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-danger btn-sm">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-3">
            @forelse($categories as $cat)
            <div class="col-6 col-md-3 col-lg-2">
                <a href="{{ route('category.products', $cat) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="fw-600 small mt-1">{{ $cat->category_name }}</div>
                    <div class="text-muted" style="font-size:0.75rem">{{ $cat->products_count }} items</div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">No categories yet.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ── Stats Strip ── --}}
<section class="counter-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3 counter-item">
                <div class="counter-number">500+</div>
                <div class="counter-label">Products Available</div>
            </div>
            <div class="col-6 col-md-3 counter-item">
                <div class="counter-number">1000+</div>
                <div class="counter-label">Happy Customers</div>
            </div>
            <div class="col-6 col-md-3 counter-item">
                <div class="counter-number">50+</div>
                <div class="counter-label">Brands</div>
            </div>
            <div class="col-6 col-md-3 counter-item">
                <div class="counter-number">24/7</div>
                <div class="counter-label">Customer Support</div>
            </div>
        </div>
    </div>
</section>

{{-- ── Featured Products ── --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="section-title">⭐ Featured Products</h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-danger btn-sm">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @forelse($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->product_name }}">
                    @else
                        <div class="card-img-top d-flex align-items-center justify-content-center" style="height:200px;background:#f0f0f0;font-size:4rem;">🏎️</div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="badge bg-secondary" style="font-size:0.7rem">{{ $product->category->category_name ?? '' }}</span>
                            <span class="badge-featured">Featured</span>
                        </div>
                        <h6 class="card-title mt-2 mb-1" style="font-family:'Rajdhani',sans-serif;font-size:1rem">{{ $product->product_name }}</h6>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="price-tag">₹{{ number_format($product->price, 2) }}</span>
                            @if($product->stock > 0)
                                <span class="stock-ok"><i class="fas fa-check-circle me-1"></i>In Stock</span>
                            @else
                                <span class="stock-low"><i class="fas fa-times-circle me-1"></i>Out of Stock</span>
                            @endif
                        </div>
                        <div class="d-flex gap-2 mt-3">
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
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="fas fa-car fa-3x mb-3 d-block"></i>
                No featured products yet. Check back soon!
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ── New Arrivals ── --}}
@if($newArrivals->isNotEmpty())
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title mb-4">🆕 New Arrivals</h2>
        <div class="row g-4">
            @foreach($newArrivals as $product)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card product-card h-100">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->product_name }}" style="height:130px;object-fit:cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center" style="height:130px;background:#f0f0f0;font-size:2.5rem;">🏎️</div>
                    @endif
                    <div class="card-body p-2">
                        <p class="small mb-1 fw-semibold" style="font-size:0.8rem">{{ Str::limit($product->product_name, 30) }}</p>
                        <div class="price-tag" style="font-size:1rem">₹{{ number_format($product->price, 2) }}</div>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-danger btn-sm mt-2 w-100" style="font-size:0.75rem">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Why Shop With Us ── --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5" style="text-align:center!important">Why Shop With Us?</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4">
                    <div style="font-size:3rem;margin-bottom:15px">🏆</div>
                    <h5 style="font-family:'Rajdhani',sans-serif">100% Authentic</h5>
                    <p class="text-muted small">All products are original Hot Wheels licensed merchandise.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <div style="font-size:3rem;margin-bottom:15px">🚚</div>
                    <h5 style="font-family:'Rajdhani',sans-serif">Fast Delivery</h5>
                    <p class="text-muted small">Quick shipping across India, free above ₹999.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <div style="font-size:3rem;margin-bottom:15px">🔒</div>
                    <h5 style="font-family:'Rajdhani',sans-serif">Secure Shopping</h5>
                    <p class="text-muted small">Safe payments with COD and online options.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <div style="font-size:3rem;margin-bottom:15px">💬</div>
                    <h5 style="font-family:'Rajdhani',sans-serif">24/7 Support</h5>
                    <p class="text-muted small">Customer service available around the clock.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
