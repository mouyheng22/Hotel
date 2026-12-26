<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; }
        .header { background: #dc3545; color: #fff; padding: 24px 32px; }
        .header h1 { margin: 0; font-size: 1.6rem; }
        .body { padding: 32px; }
        .detail-table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        .detail-table td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        .detail-table td:first-child { font-weight: bold; width: 40%; color: #666; }
        .footer { background: #222; color: #aaa; text-align: center; padding: 16px; font-size: 0.85rem; }
        .cta { display: inline-block; background: #FEA116; color: #fff; padding: 12px 24px; border-radius: 4px; text-decoration: none; font-weight: bold; margin: 16px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Booking Declined</h1>
            <p style="margin:4px 0 0;">Booking #{{ $booking->id }}</p>
        </div>
        <div class="body">
            <p>Dear {{ $booking->user->name }},</p>
            <p>Unfortunately, your booking request has been <strong>declined</strong> by the property owner. Here are the details of the declined booking:</p>

            <table class="detail-table">
                <tr><td>Room</td><td>{{ $booking->room->name }}</td></tr>
                <tr><td>Check-in</td><td>{{ $booking->check_in->format('l, F d, Y') }}</td></tr>
                <tr><td>Check-out</td><td>{{ $booking->check_out->format('l, F d, Y') }}</td></tr>
                <tr><td>Nights</td><td>{{ $booking->nights }}</td></tr>
            </table>

            <p>We encourage you to browse other available rooms and try another booking.</p>
            <a href="{{ url('/rooms') }}" class="cta">Browse Rooms</a>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Hotelier. All rights reserved.
        </div>
    </div>
</body>
</html>
