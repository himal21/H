@extends('layouts.app')
@section('title', 'About Us | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h1 style="font-family:'Rajdhani',sans-serif;font-weight:700;font-size:2.5rem">
                <span style="color:#E8000D">About</span> Hot Wheels Store
            </h1>
            <p class="text-muted fs-5 mt-3">
                We are India's premier destination for authentic Hot Wheels die-cast cars, track sets, premium collections, and combo packs.
            </p>
            <p class="text-muted">
                Founded with a passion for collecting, we bring the world's most iconic toy cars to enthusiasts across India. Whether you're a seasoned collector or just starting out, we have something for everyone.
            </p>
            <a href="{{ route('products.index') }}" class="btn btn-hw-primary mt-3 px-4">
                <i class="fas fa-shopping-bag me-2"></i>Browse Products
            </a>
        </div>
        <div class="col-md-6 text-center">
            <div style="font-size:8rem;filter:drop-shadow(0 0 30px rgba(232,0,13,0.3))">🏎️🚗🏁</div>
        </div>
    </div>

    <hr>

    <div class="row g-4 mt-3">
        <div class="col-md-3 text-center">
            <div style="font-size:3rem;margin-bottom:10px">🏆</div>
            <h5 style="font-family:'Rajdhani',sans-serif">Our Mission</h5>
            <p class="text-muted small">To make premium Hot Wheels collectibles accessible to every enthusiast across India.</p>
        </div>
        <div class="col-md-3 text-center">
            <div style="font-size:3rem;margin-bottom:10px">✅</div>
            <h5 style="font-family:'Rajdhani',sans-serif">Authenticity</h5>
            <p class="text-muted small">Every product is 100% genuine, sourced directly from authorized Hot Wheels distributors.</p>
        </div>
        <div class="col-md-3 text-center">
            <div style="font-size:3rem;margin-bottom:10px">🚀</div>
            <h5 style="font-family:'Rajdhani',sans-serif">Fast Delivery</h5>
            <p class="text-muted small">We deliver across India with care packaging to ensure your collectibles arrive safely.</p>
        </div>
        <div class="col-md-3 text-center">
            <div style="font-size:3rem;margin-bottom:10px">💬</div>
            <h5 style="font-family:'Rajdhani',sans-serif">Support 24/7</h5>
            <p class="text-muted small">Our team is always ready to help you with your orders and queries.</p>
        </div>
    </div>
</div>

@endsection
