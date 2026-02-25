<!DOCTYPE html>
<html>
<head>
    <title>Ride Booking Confirmation</title>
</head>
<body>
    <h2>Hi {{ $name }},</h2>
    <p>Your booking for the ride is <strong>confirmed</strong>!</p>

    <p><strong>Ride Details:</strong></p>
    <ul>
        <li>From: {{ $from }}</li>
        <li>To: {{ $to }}</li>
        <li>Date: {{ $date }}</li>
        <li>Time: {{ $time }}</li>
        <li>Pickup Point: {{ $pickup_point }}</li>

        <li>Seats Booked: {{ $seats }}</li>
    </ul>

    <p><strong>Driver & Car Details:</strong></p>
    <ul>
        <li>Driver Name: {{ $driver_name }}</li>
        <li>Contact Number: {{ $driver_contact }}</li>
        <li>Email: {{ $driver_email }}</li>
        <li>Car Model: {{ $car_model }}</li>
        <li>Car Number Plate: {{ $car_number_plate }}</li>
        <li>Car Color: {{ $car_color }}</li>
    </ul>

    <p>Thank you for using Chalo.com! 🚗</p>
</body>
</html>
