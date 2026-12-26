@extends('layouts.hotelier')

@section('title', 'Room Bookings - Hotelier')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 class="text-primary text-uppercase fw-bold mb-1">Property Owner</h6>
            <h2 class="fw-bold mb-0">Room Bookings</h2>
        </div>
        <a href="{{ route('owner.rooms.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-building me-1"></i>My Rooms
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-calendar2-x" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">No bookings for your rooms yet.</p>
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
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Nights</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->room->name }}</td>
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
                                <td>
                                    @if($booking->status === 'pending')
                                        <form method="POST" action="{{ route('owner.bookings.approve', $booking) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success me-1">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('owner.bookings.decline', $booking) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                                        </form>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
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
