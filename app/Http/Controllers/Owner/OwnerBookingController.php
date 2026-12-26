<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Mail\BookingApprovedMail;
use App\Mail\BookingDeclinedMail;
use App\Models\Booking;
use Illuminate\Support\Facades\Mail;

class OwnerBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'room'])
            ->whereHas('room', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('owner.bookings.index', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        $this->authorizeBooking($booking);

        $booking->update(['status' => 'approved']);
        $booking->load(['user', 'room']);

        try {
            Mail::to($booking->user->email)
                ->send(new BookingApprovedMail($booking));
        } catch (\Exception $e) {
            \Log::error('Approval email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Booking #' . $booking->id . ' approved.');
    }

    public function decline(Booking $booking)
    {
        $this->authorizeBooking($booking);

        $booking->update(['status' => 'declined']);
        $booking->load(['user', 'room']);

        try {
            Mail::to($booking->user->email)
                ->send(new BookingDeclinedMail($booking));
        } catch (\Exception $e) {
            \Log::error('Decline email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Booking #' . $booking->id . ' declined.');
    }

    private function authorizeBooking(Booking $booking): void
    {
        if (auth()->user()->isAdmin()) {
            return;
        }

        abort_if($booking->room->user_id !== auth()->id(), 403, 'You do not own this room.');
    }
}
