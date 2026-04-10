@extends('layouts.app')
@section('title', 'Login | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg" style="border-radius:18px;overflow:hidden">
                <div style="background:linear-gradient(135deg,#0D0D0D,#1A1A2E);padding:30px;text-align:center;border-bottom:3px solid #E8000D">
                    <div style="font-size:3rem">🏎️</div>
                    <h3 style="font-family:'Rajdhani',sans-serif;color:#fff;margin-top:8px">
                        <span style="color:#E8000D">HOT WHEELS</span> Login
                    </h3>
                    <p style="color:rgba(255,255,255,0.6);font-size:0.85rem">Sign in to your account</p>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope text-danger"></i></span>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-danger"></i></span>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                                    placeholder="••••••••" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <label class="form-check-label small">
                                <input type="checkbox" name="remember" class="form-check-input me-1">
                                Remember Me
                            </label>
                        </div>

                        <button type="submit" id="loginBtn" class="btn btn-hw-primary w-100 py-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="small text-muted">Don't have an account? <a href="{{ route('register') }}" class="text-danger fw-semibold">Register here</a></p>
                    </div>

                    <hr class="my-3">
                    <div class="p-3 rounded-3" style="background:#fff3cd;border:1px solid #ffc107">
                        <p class="small mb-1 fw-bold"><i class="fas fa-key me-1"></i>Demo Credentials:</p>
                        <p class="small mb-0"><strong>Admin:</strong> admin@hotwheels.com / password</p>
                        <p class="small mb-0"><strong>Customer:</strong> customer@hotwheels.com / password</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
