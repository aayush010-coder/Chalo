@extends('layouts.app') {{-- Or your base layout --}}

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/publish-ride.css') }}">
@endpush

@section('title', 'Publish Ride')

@section('content')
  <!-- Ride Publish Form -->
  <section class="ride-publish-section">
    <div class="form-container">
    <h2>Publish Your Ride</h2>



    <form id="publishRideForm" action="{{ route('driver.publish.ride.submit') }}" method="POST">
      @csrf

      <!-- Success Message -->
      @if (session('success'))
      <div class="success-message">
      {{ session('success') }}
      </div>
    @endif

      <!-- Driver Details -->
      <div class="form-section">
      <h3>Driver Details</h3>
      <div class="form-row">
        <input type="text" name="first_name" placeholder="First Name" readonly
        value="{{ old('first_name', explode(' ', $driver->name)[0] ?? '') }}" />
        <input type="text" name="last_name" placeholder="Last Name" readonly
        value="{{ old('last_name', explode(' ', $driver->name)[1] ?? '') }}" />
      </div>
      <div class="form-row">
        <input type="tel" name="contact_number" placeholder="Contact Number" readonly
        value="{{ old('contact_number', $driver->phone) }}" />
        <input type="email" name="email" placeholder="Email ID" readonly value="{{ old('email', $driver->email) }}" />
      </div>
      </div>


      <!-- Car Details -->
      <div class="form-section">
      <h3>Car Details</h3>
      <div class="form-row">
        <input type="text" name="car_model" placeholder="Car Model" required />
        <input type="text" name="car_number_plate" placeholder="Car Number Plate" required />
        <input type="text" name="car_color" placeholder="Car Color" required />
      </div>
      </div>

      <!-- Travel Details -->
      <div class="form-section">
      <h3>Travel Details</h3>
      <div class="form-row">
        <input type="text" name="from" placeholder="From (Source)" required />
        <input type="text" name="to" placeholder="To (Destination)" required />
      </div>
      <div class="form-row">
        <input type="text" name="pickup_point" placeholder="Pickup Point" required />
        <input type="time" name="pickup_time" required />
        <input type="date" name="travel_date" required />
      </div>
      <div class="form-row">
        <input type="number" name="fare" placeholder="Travel Fare (₹)" required />
        <input type="number" name="available_seats" placeholder="Available Seats" required />
      </div>
      </div>

      <!-- Additional Info -->
      <div class="form-section">
      <h3>Additional Information <span>(Optional)</span></h3>
      <textarea name="notes" placeholder="Add any notes for passengers..."></textarea>
      </div>

      <!-- Submit Button -->
      <div class="form-button">
      <button type="submit">Publish Ride</button>
      </div>
    </form>

    @if($rides->count())
    <div class="form-section">
      <h3>Your Published Rides</h3>
      <table class="rides-table">
      <thead>
      <tr>
      <th>From</th>
      <th>To</th>
      <th>Date</th>
      <th>Time</th>
      <th>Fare (₹)</th>
      <th>Seats</th>
      <th>Seats Booked</th>
      <th>Seats Left</th>
      <th>Actions</th>
      </tr>
      </thead>
      <tbody>
      @foreach($rides as $ride)
      <tr>
      <td>{{ $ride->from }}</td>
      <td>{{ $ride->to }}</td>
      <td>{{ $ride->travel_date }}</td>
      <td>{{ $ride->pickup_time }}</td>
      <td>{{ $ride->fare }}</td>
      <td>{{ $ride->available_seats }}</td>
      <td>{{ $ride->bookings->sum('seats_booked') }}</td>
      <td>{{ $ride->available_seats }}</td>
      <td>
      <a href="{{ route('driver.ride.edit', $ride->id) }}" class="btn-edit">Edit</a>
      <form action="{{ route('driver.ride.delete', $ride->id) }}" method="POST" style="display:inline;">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn-delete" onclick="return confirm('Delete this ride?')">Delete</button>
      </form>
      </td>
      </tr>

      {{-- ✅ Show passengers who booked this ride --}}
      @if($ride->bookings->count())
      <tr>
      <td colspan="9">
      <strong>Booked Passengers:</strong>
      <ul style="margin: 8px 0; padding-left: 18px;">
      @foreach($ride->bookings as $booking)
      <li>
      {{ $booking->passenger->name }} — {{ $booking->passenger->phone }} ({{ $booking->seats_booked }}
      seat{{ $booking->seats_booked > 1 ? 's' : '' }})
      </li>
      @endforeach
      </ul>
      </td>
      </tr>
      @endif
      @endforeach

      </tbody>
      </table>
    </div>
    @else
    <p style="text-align:center; margin-top: 20px;">You haven't published any rides yet.</p>
    @endif

    </div>
  </section>


@endsection