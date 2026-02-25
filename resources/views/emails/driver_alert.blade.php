<!DOCTYPE html>
<html>
<head>
    <title>New Seat Booking</title>
</head>
<body>
    <h2>Hello {{ $driverName }},</h2>

    <p>A new seat booking has been made for your ride.</p>

    <p><strong>Passenger Details:</strong></p>
    <ul>
        <li>Name: {{ $passengerName }}</li>
        <li>Email: {{ $passengerEmail }}</li>
        <li>Phone: {{ $passengerPhone }}</li>
    </ul>

    <p><strong>Ride Details:</strong></p>
    <ul>
        <li>From: {{ $from }}</li>
        <li>To: {{ $to }}</li>
        <li>Pickup Point: {{ $pickup_point }}</li>
        <li>Date: {{ $date }}</li>
        <li>Time: {{ $time }}</li>
        <li>Seats Booked: {{ $seats }}</li>
    </ul>

    <p>Log in to your dashboard to view/manage this ride.</p>

    <p>Thanks for using Chalo.com! 🚗</p>
</body>
</html>
