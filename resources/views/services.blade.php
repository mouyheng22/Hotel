@extends('layouts.hotelier')

@section('title', 'Services - Hotelier')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-primary text-uppercase fw-bold mb-2">Our Services</h6>
            <h1 class="fw-bold">Hotel <span class="text-primary text-uppercase">Services</span></h1>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="border rounded p-4 h-100 text-center">
                    <i class="fa fa-hotel fa-2x text-primary mb-3"></i>
                    <h5 class="fw-bold">Rooms &amp; Apartment</h5>
                    <p class="text-muted small mb-0">Clean rooms and serviced suites with daily housekeeping.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-4 h-100 text-center">
                    <i class="fa fa-utensils fa-2x text-primary mb-3"></i>
                    <h5 class="fw-bold">Food &amp; Restaurant</h5>
                    <p class="text-muted small mb-0">Breakfast, lunch, and dinner prepared fresh daily.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-4 h-100 text-center">
                    <i class="fa fa-spa fa-2x text-primary mb-3"></i>
                    <h5 class="fw-bold">Spa &amp; Fitness</h5>
                    <p class="text-muted small mb-0">Relaxation treatments and fitness facilities for guests.</p>
                </div>
            </div>
        </div>
    </div>
@endsection