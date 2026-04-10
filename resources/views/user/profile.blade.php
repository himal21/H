@extends('layouts.app')
@section('title', 'My Profile | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <h2 style="font-family:'Rajdhani',sans-serif;font-weight:700">
        <i class="fas fa-user-circle text-danger me-2"></i>My Profile
    </h2>

    <div class="row g-4 mt-1">
        {{-- ── Profile Info ── --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius:14px">
                <div class="card-header bg-white py-3" style="border-bottom:2px solid #f0f0f0;border-radius:14px 14px 0 0">
                    <h6 class="mb-0 brand-font"><i class="fas fa-user-edit text-danger me-2"></i>Update Profile Information</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('user.profile.update') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <input type="text" name="mobile" id="mobile"
                                class="form-control @error('mobile') is-invalid @enderror"
                                value="{{ old('mobile', $user->mobile) }}" placeholder="+91 9876543210">
                            @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Delivery Address</label>
                            <textarea name="address" id="address"
                                class="form-control @error('address') is-invalid @enderror"
                                rows="3" placeholder="Your delivery address">{{ old('address', $user->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" id="updateProfile" class="btn btn-hw-primary px-4">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── Change Password ── --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius:14px">
                <div class="card-header bg-white py-3" style="border-bottom:2px solid #f0f0f0;border-radius:14px 14px 0 0">
                    <h6 class="mb-0 brand-font"><i class="fas fa-lock text-danger me-2"></i>Change Password</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('user.password.update') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" id="current_password"
                                class="form-control" placeholder="Enter current password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Min 6 characters" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" placeholder="Repeat new password" required>
                        </div>

                        <button type="submit" id="changePassword" class="btn btn-outline-danger w-100">
                            <i class="fas fa-key me-2"></i>Change Password
                        </button>
                    </form>
                </div>
            </div>

            {{-- Account Info --}}
            <div class="card border-0 shadow-sm mt-3" style="border-radius:14px">
                <div class="card-body p-3">
                    <h6 class="brand-font mb-2">Account Info</h6>
                    <p class="small text-muted mb-1"><i class="fas fa-user-tag me-2 text-danger"></i>Role: <strong>{{ ucfirst($user->role) }}</strong></p>
                    <p class="small text-muted mb-0"><i class="fas fa-calendar me-2 text-danger"></i>Member since: <strong>{{ $user->created_at->format('d M Y') }}</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
