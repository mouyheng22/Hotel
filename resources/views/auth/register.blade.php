@extends('layouts.hotelier')

@section('title', 'Register - Hotelier')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="text-center mb-4">
                <h6 class="text-primary text-uppercase fw-bold mb-1">Create Account</h6>
                <h2 class="fw-bold">Join <span class="text-primary">Hotelier</span></h2>
                <p class="text-muted small">Register to book rooms or list your property</p>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                <i class="fa fa-user me-1 text-primary"></i> Full Name
                            </label>
                            <input id="name" type="text"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}"
                                   placeholder="Your full name"
                                   required autocomplete="name" autofocus>
                            @error('name')
                                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fa fa-envelope me-1 text-primary"></i> Email Address
                            </label>
                            <input id="email" type="email"
                                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}"
                                   placeholder="you@example.com"
                                   required autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                            @enderror
                        </div>

                        {{-- Account Type --}}
                        <div class="mb-3">
                            <label for="role" class="form-label fw-semibold">
                                <i class="fa fa-id-badge me-1 text-primary"></i> Account Type
                            </label>
                            <select id="role" name="role"
                                    class="form-select form-select-lg @error('role') is-invalid @enderror">
                                <option value="customer" {{ old('role', 'customer') === 'customer' ? 'selected' : '' }}>
                                    🧳 Customer — book hotel rooms
                                </option>
                                <option value="property_owner" {{ old('role') === 'property_owner' ? 'selected' : '' }}>
                                    🏨 Property Owner — list &amp; manage rooms
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                <i class="fa fa-lock me-1 text-primary"></i> Password
                            </label>
                            <input id="password" type="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   name="password"
                                   placeholder="Min. 8 characters"
                                   required autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold">
                                <i class="fa fa-lock me-1 text-primary"></i> Confirm Password
                            </label>
                            <input id="password-confirm" type="password"
                                   class="form-control form-control-lg"
                                   name="password_confirmation"
                                   placeholder="Repeat your password"
                                   required autocomplete="new-password">
                        </div>

                        {{-- Submit --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                <i class="fa fa-user-plus me-2"></i> Create Account
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <p class="text-center text-muted mt-3">
                Already have an account?
                <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Sign in here</a>
            </p>

        </div>
    </div>
</div>
@endsection
