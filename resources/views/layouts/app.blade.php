<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hot Wheels Online Store - Shop the best die-cast cars, track sets, and premium collections.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hot Wheels Online Store')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --hw-red: #E8000D;
            --hw-orange: #FF6B00;
            --hw-yellow: #FFD700;
            --hw-dark: #0D0D0D;
            --hw-dark2: #1A1A2E;
            --hw-gray: #2D2D2D;
            --hw-light: #F8F9FA;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        h1, h2, h3, h4, h5, .brand-font {
            font-family: 'Rajdhani', sans-serif;
        }

        /* ── Navbar ── */
        .navbar {
            background: linear-gradient(135deg, var(--hw-dark) 0%, var(--hw-dark2) 100%) !important;
            padding: 12px 0;
            box-shadow: 0 4px 20px rgba(232,0,13,0.3);
            border-bottom: 2px solid var(--hw-red);
        }

        .navbar-brand {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: 1px;
        }

        .navbar-brand .flame { color: var(--hw-red); }
        .navbar-brand .wheels { color: var(--hw-yellow); }

        .navbar .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            transition: color 0.2s;
            padding: 6px 14px;
        }

        .navbar .nav-link:hover { color: var(--hw-yellow) !important; }

        .nav-cart-badge {
            background: var(--hw-red);
            color: #fff;
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 50px;
            font-weight: 700;
            vertical-align: top;
            margin-left: 2px;
        }

        .btn-hw-primary {
            background: linear-gradient(135deg, var(--hw-red), var(--hw-orange));
            color: #fff;
            border: none;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .btn-hw-primary:hover {
            background: linear-gradient(135deg, #c8000b, #e05900);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(232,0,13,0.35);
        }

        /* ── Product Cards ── */
        .product-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }

        .product-card .card-img-top {
            height: 200px;
            object-fit: cover;
            background: #f0f0f0;
        }

        .badge-featured {
            background: linear-gradient(135deg, var(--hw-red), var(--hw-orange));
            color: #fff;
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .price-tag {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--hw-red);
        }

        /* ── Flash Messages ── */
        .alert { border-radius: 10px; border: none; }

        /* ── Footer ── */
        .footer {
            background: linear-gradient(135deg, var(--hw-dark), var(--hw-dark2));
            color: rgba(255,255,255,0.75);
            padding: 40px 0 20px;
            margin-top: 60px;
        }

        .footer h6 { color: var(--hw-yellow); font-family: 'Rajdhani', sans-serif; font-size: 1.1rem; }
        .footer a { color: rgba(255,255,255,0.65); text-decoration: none; transition: color 0.2s; }
        .footer a:hover { color: var(--hw-yellow); }
        .footer-border { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 30px; padding-top: 20px; }

        /* ── Stock Badge ── */
        .stock-low { color: #dc3545; font-size: 0.8rem; font-weight: 600; }
        .stock-ok  { color: #28a745; font-size: 0.8rem; font-weight: 600; }

        /* ── Pagination ── */
        .page-link { color: var(--hw-red); }
        .page-item.active .page-link {
            background-color: var(--hw-red);
            border-color: var(--hw-red);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-in { animation: fadeInUp 0.5s ease both; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Navbar ── --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-car-side flame"></i>
            <span class="flame">HOT</span> <span class="wheels">WHEELS</span>
        </a>
        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}"><i class="fas fa-boxes me-1"></i>Products</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}"><i class="fas fa-info-circle me-1"></i>About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}"><i class="fas fa-envelope me-1"></i>Contact</a></li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center gap-1">
                @auth
                    {{-- Cart Icon --}}
                    @if(!auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                <i class="fas fa-shopping-cart"></i>
                                @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity'); @endphp
                                @if($cartCount > 0)
                                    <span class="nav-cart-badge">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Admin Panel</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('user.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.history') }}"><i class="fas fa-receipt me-2"></i>My Orders</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
                    <li class="nav-item">
                        <a class="btn btn-hw-primary btn-sm px-3" href="{{ route('register') }}"><i class="fas fa-user-plus me-1"></i>Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- ── Flash Messages ── --}}
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

{{-- ── Page Content ── --}}
@yield('content')

{{-- ── Footer ── --}}
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="text-white brand-font mb-3"><i class="fas fa-car-side" style="color:var(--hw-red)"></i> HOT WHEELS STORE</h5>
                <p class="small">Your ultimate destination for die-cast Hot Wheels cars, track sets, premium collections, and combo packs. Collect them all!</p>
            </div>
            <div class="col-md-2 mb-4">
                <h6>Quick Links</h6>
                <ul class="list-unstyled small mt-2">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('products.index') }}">Products</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6>Customer Service</h6>
                <ul class="list-unstyled small mt-2">
                    <li><a href="{{ route('orders.history') }}">Track Order</a></li>
                    <li><a href="{{ route('user.profile') }}">My Account</a></li>
                    <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6>Contact Info</h6>
                <p class="small mt-2"><i class="fas fa-envelope me-2"></i>admin@hotwheels.com</p>
                <p class="small"><i class="fas fa-phone me-2"></i>+91 98765 43210</p>
                <p class="small"><i class="fas fa-map-marker-alt me-2"></i>Ahmedabad, Gujarat, India</p>
            </div>
        </div>
        <div class="footer-border text-center small">
            <p class="mb-0">&copy; {{ date('Y') }} Hot Wheels Online Store. All rights reserved. | MCA Lab Project</p>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
