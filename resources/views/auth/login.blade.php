@extends('layouts.hotelier')

@section('title', 'Login - Hotelier')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="text-center mb-4">
                <h6 class="text-primary text-uppercase fw-bold mb-1">Welcome Back</h6>
                <h2 class="fw-bold">Sign In to <span class="text-primary">Hotelier</span></h2>
                <p class="text-muted small">Enter your credentials to access your account</p>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fa fa-envelope me-1 text-primary"></i> Email Address
                            </label>
                            <input id="email" type="email"
                                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}"
                                   placeholder="you@example.com"
                                   required autocomplete="email" autofocus>
                            @error('email')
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
                                   placeholder="••••••••"
                                   required autocomplete="current-password">
                            @error('password')
                                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                            @enderror
                        </div>

                        {{-- Remember Me --}}
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="remember">Remember Me</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-primary text-decoration-none small">Forgot Password?</a>
                            @endif
                        </div>

                        {{-- Submit --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                <i class="fa fa-sign-in-alt me-2"></i> Login
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <p class="text-center text-muted mt-3">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Register here</a>
            </p>

        </div>
    </div>
</div>
@endsection
