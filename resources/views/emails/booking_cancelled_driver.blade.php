<!DOCTYPE html>
<html>
<head>
    <title>Booking Cancelled by Passenger</title>
</head>
<body>
    <h2>Hello {{ $booking->ride->first_name }},</h2>

    <p>One of your passengers <strong>{{ $booking->passenger->name }}</strong> has cancelled their seat booking.</p>

    <p>Details of the ride:</p>
    <ul>
        <li><strong>Route:</strong> {{ $booking->ride->from }} → {{ $booking->ride->to }}</li>
        <li><strong>Date:</strong> {{ $booking->ride->travel_date }}</li>
        <li><strong>Time:</strong> {{ $booking->ride->pickup_time }}</li>
        <li><strong>Seats Cancelled:</strong> {{ $booking->seats_booked }}</li>
    </ul>

    <p>Your seat availability has been automatically updated in the system.</p>

    <p>Thank you for using Chalo.com!</p>
</body>
</html>
