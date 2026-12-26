@extends('layouts.hotelier')

@section('title', 'My Rooms - Hotelier')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 class="text-primary text-uppercase fw-bold mb-1">Property Owner</h6>
            <h2 class="fw-bold mb-0">My Rooms</h2>
        </div>
        <a href="{{ route('owner.rooms.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Add Room
        </a>
    </div>

    @if($rooms->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-building" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">You have not added any rooms yet.</p>
            <a href="{{ route('owner.rooms.create') }}" class="btn btn-primary mt-2">Add Your First Room</a>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Price / Night</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rooms as $room)
                            <tr>
                                <td>{{ $room->id }}</td>
                                <td>{{ $room->name }}</td>
                                <td>{{ $room->roomType?->name ?? '—' }}</td>
                                <td>${{ number_format($room->price_per_night, 2) }}</td>
                                <td>{{ $room->capacity }}</td>
                                <td>
                                    <span class="badge bg-{{ $room->status === 'available' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($room->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('owner.rooms.edit', $room) }}"
                                       class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form method="POST" action="{{ route('owner.rooms.destroy', $room) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this room?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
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
