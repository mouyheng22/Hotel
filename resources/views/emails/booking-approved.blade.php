<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; }
        .header { background: #28a745; color: #fff; padding: 24px 32px; }
        .header h1 { margin: 0; font-size: 1.6rem; }
        .body { padding: 32px; }
        .detail-table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        .detail-table td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        .detail-table td:first-child { font-weight: bold; width: 40%; color: #666; }
        .total { font-size: 1.3rem; color: #FEA116; font-weight: bold; }
        .footer { background: #222; color: #aaa; text-align: center; padding: 16px; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Booking Approved!</h1>
            <p style="margin:4px 0 0;">Booking #{{ $booking->id }}</p>
        </div>
        <div class="body">
            <p>Dear {{ $booking->user->name }},</p>
            <p>Great news! Your booking has been <strong>approved</strong>. We look forward to welcoming you.</p>

            <table class="detail-table">
                <tr><td>Room</td><td>{{ $booking->room->name }}</td></tr>
                <tr><td>Check-in</td><td>{{ $booking->check_in->format('l, F d, Y') }}</td></tr>
                <tr><td>Check-out</td><td>{{ $booking->check_out->format('l, F d, Y') }}</td></tr>
                <tr><td>Nights</td><td>{{ $booking->nights }}</td></tr>
                <tr><td>Total Price</td><td class="total">${{ number_format($booking->total_price, 2) }}</td></tr>
            </table>

            <p>If you have any questions, please contact us. See you soon!</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Hotelier. All rights reserved.
        </div>
    </div>
</body>
</html>
