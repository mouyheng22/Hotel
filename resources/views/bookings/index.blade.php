@extends('layouts.hotelier')

@section('title', 'My Bookings - Hotelier')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 class="text-primary text-uppercase fw-bold mb-1">Reservations</h6>
            <h2 class="fw-bold mb-0">My Bookings</h2>
        </div>
        <a href="{{ route('rooms') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Book a Room
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">You have no bookings yet.</p>
            <a href="{{ route('rooms') }}" class="btn btn-primary mt-2">Browse Rooms</a>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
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
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="btn btn-sm btn-outline-primary me-1">View</a>
                                    @if(in_array($booking->status, ['pending', 'approved']))
                                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Cancel this booking?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                        </form>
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
