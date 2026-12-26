@extends('layouts.hotelier')

@section('title', 'Booking #' . $booking->id . ' - Hotelier')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="text-primary text-uppercase fw-bold mb-1">Booking Details</h6>
                    <h2 class="fw-bold mb-0">Booking #{{ $booking->id }}</h2>
                </div>
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            @php
                $badgeMap = [
                    'pending'   => 'warning',
                    'approved'  => 'success',
                    'declined'  => 'danger',
                    'cancelled' => 'secondary',
                ];
                $badge = $badgeMap[$booking->status] ?? 'secondary';
            @endphp

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Status</span>
                    <span class="badge bg-{{ $badge }} fs-6">{{ ucfirst($booking->status) }}</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase small fw-bold">Room</h6>
                            <p class="fw-semibold mb-0">{{ $booking->room->name }}</p>
                            @if($booking->room->roomType)
                                <span class="badge bg-secondary">{{ $booking->room->roomType->name }}</span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase small fw-bold">Price per Night</h6>
                            <p class="fw-semibold mb-0">${{ number_format($booking->room->price_per_night, 2) }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted text-uppercase small fw-bold">Check-in</h6>
                            <p class="fw-semibold mb-0">{{ $booking->check_in->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted text-uppercase small fw-bold">Check-out</h6>
                            <p class="fw-semibold mb-0">{{ $booking->check_out->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted text-uppercase small fw-bold">Nights</h6>
                            <p class="fw-semibold mb-0">{{ $booking->nights }}</p>
                        </div>
                        <div class="col-12">
                            <h6 class="text-muted text-uppercase small fw-bold">Total Price</h6>
                            <p class="fs-4 fw-bold text-primary mb-0">${{ number_format($booking->total_price, 2) }}</p>
                        </div>
                        @if($booking->special_requests)
                            <div class="col-12">
                                <h6 class="text-muted text-uppercase small fw-bold">Special Requests</h6>
                                <p class="mb-0">{{ $booking->special_requests }}</p>
                            </div>
                        @endif
                        <div class="col-12">
                            <h6 class="text-muted text-uppercase small fw-bold">Booked On</h6>
                            <p class="mb-0">{{ $booking->created_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                    </div>
                </div>
                @if(in_array($booking->status, ['pending', 'approved']))
                    <div class="card-footer bg-light">
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                              onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-x-circle me-1"></i>Cancel Booking
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
