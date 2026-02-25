<!DOCTYPE html>
<html>
<head>
    <title>Booking Cancelled</title>
</head>
<body>
    <h2>Hello {{ $booking->passenger->name }},</h2>

    <p>Your booking from <strong>{{ $booking->ride->from }}</strong> to <strong>{{ $booking->ride->to }}</strong> on <strong>{{ $booking->ride->travel_date }}</strong> has been <span style="color: red;"><strong>cancelled</strong></span>.</p>

    <p>If this was a mistake, please book again soon!</p>

    <p>Thanks for using Chalo.com 😊</p>
</body>
</html>
