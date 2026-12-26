@extends('layouts.hotelier')

@section('title', 'Home - Hotelier')

@section('content')
    {{-- Hero Banner --}}
    <div class="position-relative overflow-hidden mb-5 bg-dark" style="min-height: 420px;">
        <img src="https://imgs.search.brave.com/_L6FHPqJX86WxGp6jsVft-BAepiIndnQPsgccpB7KgM/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9zLnlp/bWcuY29tL2xvL215/c3RlcmlvL2FwaS8z/YTkxZGJiNTAyNTdi/NWU2YTI3YzZiYzk3/MmJhY2RlYTdjZTE0/NjFjMmE3M2QxMjk5/NDk1Nzk0MDI3YTVj/ODA3L2xpZ2h0eWVh/cl9uZXR3b3JrYXBp/L3Jlc2l6ZWZpbGxf/dzk3NjtxdWFsaXR5/XzgwO2Zvcm1hdF93/ZWJwL2h0dHBzOi8v/bWVkaWEuemVuZnMu/Y29tL2VuL3N0eWxl/Y2FzdGVyXzkzNS8w/NDFhMDQ2MjI3NmMy/YjczMzQxNDY2YTlk/OWIzYTUwNg"
             class="w-100 h-100 position-absolute top-0 start-0"
             alt="Luxury Hotel Room"
             style="object-fit: cover;">
        <div class="position-relative d-flex align-items-center justify-content-center text-center text-white p-4"
             style="min-height: 420px; background: rgba(0, 0, 0, 0.5);">
            <div>
                <h6 class="text-uppercase fw-bold text-warning mb-2">Luxury Living</h6>
                <h1 class="display-5 fw-bold mb-0">Discover A Brand Luxurious Hotel</h1>
            </div>
        </div>
    </div>

    {{-- About Preview --}}
    <div class="container py-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h6 class="text-primary text-uppercase fw-bold">About Us</h6>
                <h2 class="fw-bold mb-3">Welcome to <span class="text-primary">HOTELIER</span></h2>
                <p class="text-muted">Experience comfortable rooms, warm hospitality, and modern amenities during your stay.</p>
                <a href="{{ route('about') }}" class="btn btn-primary px-4 py-2">Explore More</a>
            </div>
            <div class="col-lg-6">
                <img src="https://t4.ftcdn.net/jpg/12/00/63/91/360_F_1200639111_71m7L2Zhb2UBy8XOL0gARdQeCW34Q6re.jpg"
                     class="img-fluid rounded w-100"
                     alt="About Hotelier"
                     style="height: 320px; object-fit: cover;">
            </div>
        </div>
    </div>
@endsection