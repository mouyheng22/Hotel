@extends('layouts.hotelier')

@section('title', 'About Us - Hotelier')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-primary text-uppercase fw-bold mb-2">About Us</h6>
            <h1 class="fw-bold">About <span class="text-primary text-uppercase">Hotelier</span></h1>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <p class="text-muted">
                    Hotelier offers comfortable rooms, attentive service, and a welcoming stay in Phnom Penh for business and leisure guests.
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-4">
                        <div class="border rounded p-3 text-center">
                            <h4 class="fw-bold text-primary mb-0">120+</h4>
                            <small class="text-muted">Rooms</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-3 text-center">
                            <h4 class="fw-bold text-primary mb-0">45+</h4>
                            <small class="text-muted">Staff</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-3 text-center">
                            <h4 class="fw-bold text-primary mb-0">4.9★</h4>
                            <small class="text-muted">Rating</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.prismic.io/luxdeco-dev/Mzc0NTQwZmQtOTA1Ni00MmNmLWEwZmEtNTBjZmUxMzE5NzMx_7_beautiful_feature_wall_ideas_for_your_living_room___luxdeco.com_5.jpg?auto=compress,format&fit=max&w=2560&q=75&rect=0,0,1781,1155" class="img-fluid rounded w-100" alt="About Hotelier" style="max-height: 340px; object-fit: cover;">
            </div>
        </div>
    </div>
@endsection