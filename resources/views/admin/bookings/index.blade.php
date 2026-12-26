@extends('layouts.hotelier')

@section('title', 'All Bookings - Hotelier')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 class="text-primary text-uppercase fw-bold mb-1">Administration</h6>
            <h2 class="fw-bold mb-0">All Bookings</h2>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="text-center py-5">
            <p class="text-muted">No bookings have been made yet.</p>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Room</th>
                            <th>Owner</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Nights</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->room->name }}</td>
                                <td>{{ $booking->room->user->name ?? '—' }}</td>
                                <td>{{ $booking->check_in->format('M d, Y') }}</td>
                                <td>{{ $booking->check_out->format('M d, Y') }}</td>
                                <td>{{ $booking->nights }}</td>
                                <td>${{ number_format($booking->total_price, 2) }}</td>
                                <td>
                                    @php
                                        $badgeMap = [
                                            'pending'   => 'warning',
                                            'approved'  => 'success',
                                            'declined'  => 'danger',
                                            'cancelled' => 'secondary',
                                        ];
                                        $badge = $badgeMap[$booking->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">{{ ucfirst($booking->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
