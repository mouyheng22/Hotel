<?php

namespace App\Http\Controllers;

use App\Mail\BookingCancelledAdminMail;
use App\Mail\BookingCancelledOwnerMail;
use App\Mail\BookingConfirmationMail;
use App\Mail\NewBookingNotificationMail;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    // Always notify this address on every booking event
    private function adminEmail(): string
    {
        return env('ADMIN_NOTIFICATION_EMAIL', 'hengbee220622@gmail.com');
    }

    public function index()
    {
        $bookings = Booking::with(['room.roomType'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(int $room)
    {
        $room = Room::with('roomType')->findOrFail($room);

        return view('bookings.create', compact('room'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'          => ['required', 'exists:rooms,id'],
            'check_in'         => ['required', 'date', 'after_or_equal:today'],
            'check_out'        => ['required', 'date', 'after:check_in'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ]);

        $room   = Room::findOrFail($validated['room_id']);
        $nights = (int) \Carbon\Carbon::parse($validated['check_in'])
            ->diffInDays(\Carbon\Carbon::parse($validated['check_out']));

        $totalPrice = $nights * $room->price_per_night;

        $booking = Booking::create([
            'user_id'          => auth()->id(),
            'room_id'          => $room->id,
            'check_in'         => $validated['check_in'],
            'check_out'        => $validated['check_out'],
            'total_price'      => $totalPrice,
            'status'           => 'pending',
            'special_requests' => $validated['special_requests'] ?? null,
        ]);

        $booking->load(['user', 'room.user']);

        // 1. Email to customer (booking confirmation)
        try {
            Mail::to($booking->user->email)
                ->send(new BookingConfirmationMail($booking));
        } catch (\Exception $e) {
            \Log::error('Booking confirmation email failed: ' . $e->getMessage());
        }

        // 2. Email to property owner (new booking notification)
        try {
            $ownerEmail = $booking->room->user
                ? $booking->room->user->email
                : $this->adminEmail();

            Mail::to($ownerEmail)
                ->send(new NewBookingNotificationMail($booking));
        } catch (\Exception $e) {
            \Log::error('Owner notification email failed: ' . $e->getMessage());
        }

        // 3. Always notify admin email (hengbee220622@gmail.com)
        try {
            $adminEmail = $this->adminEmail();
            // Only send separately if admin email is different from customer & owner
            if ($adminEmail !== $booking->user->email) {
                Mail::to($adminEmail)
                    ->send(new NewBookingNotificationMail($booking));
            }
        } catch (\Exception $e) {
            \Log::error('Admin booking notification email failed: ' . $e->getMessage());
        }

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Your booking has been submitted successfully!');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        $booking->load(['room.roomType', 'room.user']);

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        if (! in_array($booking->status, ['pending', 'approved'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);
        $booking->load(['user', 'room.user']);

        // 1. Email to property owner
        try {
            $ownerEmail = $booking->room->user
                ? $booking->room->user->email
                : $this->adminEmail();

            Mail::to($ownerEmail)
                ->send(new BookingCancelledOwnerMail($booking));
        } catch (\Exception $e) {
            \Log::error('Cancellation owner email failed: ' . $e->getMessage());
        }

        // 2. Email to all admins in DB
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            try {
                Mail::to($admin->email)
                    ->send(new BookingCancelledAdminMail($booking));
            } catch (\Exception $e) {
                \Log::error('Cancellation admin email failed: ' . $e->getMessage());
            }
        }

        // 3. Always notify hengbee220622@gmail.com
        try {
            Mail::to($this->adminEmail())
                ->send(new BookingCancelledAdminMail($booking));
        } catch (\Exception $e) {
            \Log::error('Admin cancellation notification failed: ' . $e->getMessage());
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Booking #' . $booking->id . ' has been cancelled.');
    }
}
