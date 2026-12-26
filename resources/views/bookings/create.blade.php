@extends('layouts.hotelier')

@section('title', 'Book Room - Hotelier')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h6 class="text-primary text-uppercase fw-bold mb-1">Make a Reservation</h6>
            <h2 class="fw-bold mb-4">Book: {{ $room->name }}</h2>

            <div class="row mb-4">
                <div class="col-md-5">
                    @if($room->image)
                        <img src="{{ $room->image }}" class="img-fluid rounded" alt="{{ $room->name }}"
                             style="height: 200px; width: 100%; object-fit: cover;">
                    @endif
                </div>
                <div class="col-md-7">
                    <h5 class="fw-bold">{{ $room->name }}</h5>
                    @if($room->roomType)
                        <span class="badge bg-secondary mb-2">{{ $room->roomType->name }}</span>
                    @endif
                    <p class="text-muted">{{ $room->description }}</p>
                    <p class="mb-1"><i class="bi bi-people me-2"></i>Capacity: {{ $room->capacity }}</p>
                    <p class="fs-5 fw-bold text-primary">${{ number_format($room->price_per_night, 2) }} / night</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->id }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="check_in" class="form-label fw-semibold">Check-in Date</label>
                                <input type="date"
                                       id="check_in"
                                       name="check_in"
                                       class="form-control @error('check_in') is-invalid @enderror"
                                       value="{{ old('check_in') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="check_out" class="form-label fw-semibold">Check-out Date</label>
                                <input type="date"
                                       id="check_out"
                                       name="check_out"
                                       class="form-control @error('check_out') is-invalid @enderror"
                                       value="{{ old('check_out') }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       required>
                                @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="special_requests" class="form-label fw-semibold">Special Requests <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea id="special_requests"
                                          name="special_requests"
                                          class="form-control @error('special_requests') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Early check-in, extra pillows, dietary requirements…">{{ old('special_requests') }}</textarea>
                                @error('special_requests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="alert alert-info d-none" id="price-preview">
                                    <strong>Estimated Total:</strong>
                                    <span id="price-preview-text"></span>
                                </div>
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Confirm Booking</button>
                                <a href="{{ route('rooms') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pricePerNight = {{ $room->price_per_night }};
    const checkIn  = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const preview  = document.getElementById('price-preview');
    const previewText = document.getElementById('price-preview-text');

    function updatePreview() {
        if (checkIn.value && checkOut.value) {
            const d1 = new Date(checkIn.value);
            const d2 = new Date(checkOut.value);
            const nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
            if (nights > 0) {
                const total = (nights * pricePerNight).toFixed(2);
                previewText.textContent = nights + ' night(s) × $' + pricePerNight.toFixed(2) + ' = $' + total;
                preview.classList.remove('d-none');
                return;
            }
        }
        preview.classList.add('d-none');
    }

    checkIn.addEventListener('change', updatePreview);
    checkOut.addEventListener('change', updatePreview);
</script>
@endpush
