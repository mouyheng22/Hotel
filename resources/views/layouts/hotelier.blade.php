<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Hotelier - Hotel HTML Template')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" onerror="this.onerror=null;this.href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';">

    <!-- Template Libraries & Custom Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: 'Heebo', sans-serif;
            background-color: #f8f9fa;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Montserrat', sans-serif;
        }
        .text-primary {
            color: #FEA116 !important;
        }
        .bg-primary, .btn-primary {
            background-color: #FEA116 !important;
            border-color: #FEA116 !important;
        }
        .btn-primary:hover {
            background-color: #e58e0b !important;
            border-color: #e58e0b !important;
        }
        .badge-role {
            font-size: 0.65rem;
            vertical-align: middle;
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="container-xxl bg-white p-0 shadow-sm">
        <!-- Header Start -->
        <div class="container-fluid bg-dark px-0">
            <div class="row gx-0">
                <div class="col-lg-3 bg-dark d-none d-lg-flex align-items-center justify-content-center">
                    <a href="{{ url('/') }}" class="navbar-brand m-0 p-0">
                        <h1 class="m-0 text-primary text-uppercase fw-bold">Hotelier</h1>
                    </a>
                </div>
                <div class="col-lg-9">
                    <nav class="navbar navbar-expand-lg bg-dark navbar-dark p-3 p-lg-0">
                        <a href="{{ url('/') }}" class="navbar-brand d-block d-lg-none">
                            <h1 class="m-0 text-primary text-uppercase fw-bold">Hotelier</h1>
                        </a>
                        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                            <div class="navbar-nav py-0">
                                <a href="{{ url('/') }}" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
                                <a href="{{ url('/about') }}" class="nav-item nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>
                                <a href="{{ url('/services') }}" class="nav-item nav-link {{ request()->is('services') ? 'active' : '' }}">Services</a>
                                <a href="{{ url('/rooms') }}" class="nav-item nav-link {{ request()->is('rooms') ? 'active' : '' }}">Rooms</a>
                                <a href="{{ url('/contact') }}" class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a>
                            </div>

                            <div class="d-flex gap-2 px-lg-3 mt-3 mt-lg-0 align-items-center">
                                @auth
                                    @if(Auth::user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm px-3 py-2">
                                            <i class="bi bi-speedometer2 me-1"></i>Admin Panel
                                        </a>
                                    @elseif(Auth::user()->isPropertyOwner())
                                        <a href="{{ route('owner.rooms.index') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                                            <i class="bi bi-building me-1"></i>My Properties
                                        </a>
                                        <a href="{{ route('owner.bookings.index') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                                            <i class="bi bi-calendar-check me-1"></i>Bookings
                                        </a>
                                    @else
                                        <a href="{{ route('bookings.index') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                                            <i class="bi bi-calendar-check me-1"></i>My Bookings
                                        </a>
                                    @endif

                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2">
                                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3 py-2">Log in</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3 py-2">Register</a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Header End -->

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer Start -->
        <div class="container-fluid bg-dark text-light footer mt-5 pt-5">
            <div class="container pb-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-4">
                        <div class="bg-primary rounded p-4">
                            <a href="{{ url('/') }}" class="text-decoration-none">
                                <h2 class="text-white text-uppercase mb-3">Hotelier</h2>
                            </a>
                            <p class="text-white mb-0">Luxury hotel experience integrated with Laravel &amp; Bootstrap 5.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <h6 class="text-start text-primary text-uppercase mb-4">Contact</h6>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Phnom Penh, Cambodia</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+855 15 5856 92</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>nakmouyheng5@gmail.com</p>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <h6 class="text-start text-primary text-uppercase mb-4">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a class="text-light text-decoration-none" href="{{ url('/about') }}">About Us</a></li>
                            <li class="mb-2"><a class="text-light text-decoration-none" href="{{ url('/rooms') }}">Rooms</a></li>
                            <li class="mb-2"><a class="text-light text-decoration-none" href="{{ url('/contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="container border-top border-secondary py-4">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="text-primary text-decoration-none" href="{{ url('/') }}">Hotelier</a>, All Right Reserved.
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    @stack('scripts')
</body>

</html>
