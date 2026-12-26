@extends('layouts.hotelier')

@section('title', 'Contact Us - Hotelier')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-primary text-uppercase fw-bold mb-2">Contact Us</h6>
            <h1 class="fw-bold">Get In <span class="text-primary text-uppercase">Touch</span></h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="border rounded p-4 h-100">
                    <h5 class="fw-bold mb-3">Hotel Information</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-2"></i>Phnom Penh, Cambodia</p>
                    <p class="mb-2"><i class="fa fa-phone-alt text-primary me-2"></i>+855 15 5856 92</p>
                    <p class="mb-0"><i class="fa fa-envelope text-primary me-2"></i>nakmouyheng5@gmail.com</p>
                </div>
            </div>
            <div class="col-lg-7">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form class="border rounded p-4" action="{{ url('/contact') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter your name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Your Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="form-control @error('subject') is-invalid @enderror" placeholder="Booking or inquiry" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" placeholder="Write your message..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection