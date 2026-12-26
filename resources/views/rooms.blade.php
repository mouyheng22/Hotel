@extends('layouts.hotelier')

@section('title', 'Rooms - Hotelier')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-primary text-uppercase fw-bold mb-2">Our Rooms</h6>
            <h1 class="fw-bold">Available <span class="text-primary text-uppercase">Rooms</span></h1>
        </div>

        @if($rooms->isEmpty())
            <div class="text-center py-5">
                <p class="text-muted">No rooms are currently available. Please check back soon.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($rooms as $room)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            @if($room->image)
                                <img src="{{ $room->image }}"
                                     class="card-img-top"
                                     alt="{{ $room->name }}"
                                     style="height: 220px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center"
                                     style="height: 220px;">
                                    <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="fw-bold mb-0">{{ $room->name }}</h5>
                                    <span class="badge bg-primary">${{ number_format($room->price_per_night, 0) }}/Night</span>
                                </div>
                                @if($room->roomType)
                                    <span class="badge bg-secondary mb-2">{{ $room->roomType->name }}</span>
                                @endif
                                <p class="text-muted small mb-1">{{ $room->description }}</p>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-people me-1"></i>Capacity: {{ $room->capacity }}
                                    @if($room->status === 'unavailable')
                                        <span class="badge bg-danger ms-2">Unavailable</span>
                                    @endif
                                </p>

                                @auth
                                    @if($room->status === 'available')
                                        <a href="{{ route('bookings.create', $room->id) }}"
                                           class="btn btn-sm btn-primary">Book Now</a>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>Unavailable</button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
                                        Login to Book
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
