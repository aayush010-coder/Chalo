@extends('layouts.app')

@section('title', 'Your Bookings')

@section('content')
<div class="container">
  <h2>Your Bookings</h2>

  @if ($bookings->count())
    <table class="table">
      <thead>
        <tr>
          <th>From</th>
          <th>To</th>
          <th>Date</th>
          <th>Time</th>
          <th>Seats Booked</th>
          <th>Fare</th>
          <th>Driver Contact</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($bookings as $booking)
          <tr>
            <td>{{ $booking->ride->from }}</td>
            <td>{{ $booking->ride->to }}</td>
            <td>{{ $booking->ride->travel_date }}</td>
            <td>{{ $booking->ride->pickup_time }}</td>
            <td>{{ $booking->seats_booked }}</td>
            <td>₹{{ $booking->ride->fare }}</td>
            <td>{{ $booking->ride->contact_number }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @else
    <p>You haven't booked any rides yet.</p>
  @endif
</div>
@endsection
