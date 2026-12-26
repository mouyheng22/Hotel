@extends('layouts.hotelier')

@section('title', 'Edit Room - Hotelier')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="text-primary text-uppercase fw-bold mb-1">Property Owner</h6>
                    <h2 class="fw-bold mb-0">Edit Room: {{ $room->name }}</h2>
                </div>
                <a href="{{ route('owner.rooms.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('owner.rooms.update', $room) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Room Name</label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $room->name) }}"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="room_type_id" class="form-label fw-semibold">Room Type</label>
                                <select id="room_type_id"
                                        name="room_type_id"
                                        class="form-select @error('room_type_id') is-invalid @enderror"
                                        required>
                                    <option value="">Select type…</option>
                                    @foreach($roomTypes as $type)
                                        <option value="{{ $type->id }}"
                                            {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="price_per_night" class="form-label fw-semibold">Price per Night ($)</label>
                                <input type="number"
                                       id="price_per_night"
                                       name="price_per_night"
                                       class="form-control @error('price_per_night') is-invalid @enderror"
                                       value="{{ old('price_per_night', $room->price_per_night) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                                @error('price_per_night')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="capacity" class="form-label fw-semibold">Capacity</label>
                                <input type="number"
                                       id="capacity"
                                       name="capacity"
                                       class="form-control @error('capacity') is-invalid @enderror"
                                       value="{{ old('capacity', $room->capacity) }}"
                                       min="1"
                                       required>
                                @error('capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select id="status"
                                        name="status"
                                        class="form-select @error('status') is-invalid @enderror"
                                        required>
                                    <option value="available" {{ old('status', $room->status) === 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="unavailable" {{ old('status', $room->status) === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">Description <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea id="description"
                                          name="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="3">{{ old('description', $room->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="image" class="form-label fw-semibold">Image URL <span class="text-muted fw-normal">(optional)</span></label>
                                <input type="url"
                                       id="image"
                                       name="image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       value="{{ old('image', $room->image) }}"
                                       placeholder="https://…">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Update Room</button>
                                <a href="{{ route('owner.rooms.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
