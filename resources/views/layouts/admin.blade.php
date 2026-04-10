<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Hot Wheels Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --hw-red: #E8000D;
            --hw-orange: #FF6B00;
            --hw-yellow: #FFD700;
            --hw-dark: #0D0D0D;
            --hw-dark2: #1A1A2E;
            --sidebar-w: 260px;
        }

        body { font-family: 'Inter', sans-serif; background: #f1f3f6; }
        h1,h2,h3,h4,h5,.brand-font { font-family: 'Rajdhani', sans-serif; }

        /* ── Sidebar ── */
        .admin-sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: linear-gradient(180deg, var(--hw-dark) 0%, var(--hw-dark2) 100%);
            border-right: 2px solid var(--hw-red);
            overflow-y: auto;
            z-index: 1000;
            padding-bottom: 30px;
        }

        .sidebar-brand {
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
        }

        .sidebar-brand .flame { color: var(--hw-red); }
        .sidebar-brand .wheels { color: var(--hw-yellow); }

        .sidebar-nav { padding: 15px 0; }
        .sidebar-label {
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 15px 20px 5px;
        }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.75);
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.92rem;
            transition: all 0.25s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            color: #fff;
            background: rgba(232,0,13,0.15);
            border-left-color: var(--hw-red);
        }

        .sidebar-nav .nav-link i { width: 18px; text-align: center; color: var(--hw-red); }

        /* ── Main Content ── */
        .admin-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
        }

        .admin-topbar {
            background: #fff;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e0e0e0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .admin-content { padding: 30px; }

        /* ── Cards ── */
        .stat-card {
            border: none;
            border-radius: 16px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
            transition: transform 0.25s;
        }

        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .stat-value { font-family: 'Rajdhani', sans-serif; font-size: 2rem; font-weight: 700; }

        .btn-hw { background: linear-gradient(135deg, var(--hw-red), var(--hw-orange)); color: #fff; border: none; font-family: 'Rajdhani', sans-serif; font-weight: 600; transition: all 0.3s; }
        .btn-hw:hover { background: linear-gradient(135deg, #c8000b, #e05900); color: #fff; transform: translateY(-1px); }

        .table th { background: #f8f9fa; font-family: 'Rajdhani', sans-serif; font-size: 0.9rem; letter-spacing: 0.5px; }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── Sidebar ── --}}
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-car-side flame"></i>
        <span class="flame">HOT</span> <span class="wheels">WHEELS</span>
        <div style="font-size:0.7rem; color:rgba(255,255,255,0.5); font-family:'Inter',sans-serif; margin-top:2px;">Admin Panel</div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-label">Main</div>
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <div class="sidebar-label">Catalog</div>
        <a class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
            <i class="fas fa-tags"></i> Categories
        </a>
        <a class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
            <i class="fas fa-car"></i> Products
        </a>

        <div class="sidebar-label">Orders</div>
        <a class="nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="fas fa-shopping-bag"></i> All Orders
        </a>

        <div class="sidebar-label">Users</div>
        <a class="nav-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}" href="{{ route('admin.customers') }}">
            <i class="fas fa-users"></i> Customers
        </a>

        <div class="sidebar-label">Store</div>
        <a class="nav-link" href="{{ route('home') }}" target="_blank">
            <i class="fas fa-store"></i> View Store
        </a>

        <div class="sidebar-label">Account</div>
        <a class="nav-link text-danger-emphasis" href="#" onclick="event.preventDefault(); document.getElementById('sidebarLogout').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
        <form id="sidebarLogout" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    </nav>
</aside>

{{-- ── Main Area ── --}}
<div class="admin-main">
    <div class="admin-topbar">
        <div>
            <h5 class="mb-0 brand-font">@yield('page-title', 'Dashboard')</h5>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-muted"><i class="fas fa-user-shield me-1 text-danger"></i>{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="admin-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-3">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
