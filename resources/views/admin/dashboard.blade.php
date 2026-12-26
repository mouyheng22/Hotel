@extends('layouts.hotelier')

@section('title', 'Admin Dashboard - Hotelier')

@section('content')
<div class="container py-5">
    <h6 class="text-primary text-uppercase fw-bold mb-1">Administration</h6>
    <h2 class="fw-bold mb-4">Dashboard</h2>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <i class="bi bi-people-fill text-primary mb-2" style="font-size: 2.5rem;"></i>
                <h1 class="fw-bold">{{ $stats['users'] }}</h1>
                <p class="text-muted mb-0">Total Users</p>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary mt-3">View Users</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <i class="bi bi-building-fill text-primary mb-2" style="font-size: 2.5rem;"></i>
                <h1 class="fw-bold">{{ $stats['rooms'] }}</h1>
                <p class="text-muted mb-0">Total Rooms</p>
                <a href="{{ route('rooms') }}" class="btn btn-sm btn-outline-primary mt-3">View Rooms</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <i class="bi bi-calendar-check-fill text-primary mb-2" style="font-size: 2.5rem;"></i>
                <h1 class="fw-bold">{{ $stats['bookings'] }}</h1>
                <p class="text-muted mb-0">Total Bookings</p>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary mt-3">View Bookings</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('admin.users') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <i class="bi bi-people fs-3 text-primary"></i>
                    <span class="fw-semibold">Manage Users</span>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.bookings.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <i class="bi bi-journal-bookmark fs-3 text-primary"></i>
                    <span class="fw-semibold">All Bookings</span>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('owner.rooms.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3">
                    <i class="bi bi-building fs-3 text-primary"></i>
                    <span class="fw-semibold">Manage Rooms</span>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
