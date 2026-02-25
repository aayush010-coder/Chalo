@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/book-ride.css') }}">
@endpush

@section('content')
  <main class="main-container">
    <h1>Search a Ride</h1>

    @if (session('success'))
    <div class="success-message">
    {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="error-message">
    {{ session('error') }}
    </div>
    @endif

    <!-- Passenger Details -->
    <section class="form-section">
    <h2>Passenger Details</h2>
    <div class="input-grid">
      <input type="text" name="first_name" value="{{ $passengerDetails['first_name'] ?? '' }}" readonly>
      <input type="text" name="last_name" value="{{ $passengerDetails['last_name'] ?? '' }}" readonly>
    </div>
    <div class="input-grid">
      <input type="tel" name="phone" value="{{ $passengerDetails['phone'] ?? '' }}" readonly>
      <input type="email" name="email" value="{{ $passengerDetails['email'] ?? '' }}" readonly>
    </div>
    </section>

    <!-- Travel Details -->
    <section class="form-section">
    <h2>Travel Details</h2>
    <form action="{{ route('book.ride.search') }}" method="POST">
      @csrf
      <div class="input-grid">
      <input type="text" name="from" placeholder="From (Source)" value="{{ old('from', $search['from'] ?? '') }}"
        required>
      <input type="text" name="to" placeholder="To (Destination)" value="{{ old('to', $search['to'] ?? '') }}"
        required>
      <input type="date" name="travel_date" value="{{ old('travel_date', $search['travel_date'] ?? '') }}" required>
      </div>
      <button class="submit-btn" type="submit">Search Ride</button>
    </form>
    </section>

    @if(isset($rides))
    <section class="form-section">
    <h2>Available Rides</h2>

    @if(count($rides))
    <table class="rides-table">
      <thead>
      <tr>
      <th>From</th>
      <th>To</th>
      <th>Date</th>
      <th>Time</th>
      <th>Fare</th>
      <th>Seats</th>
      <th>Driver</th>
      <th>Driver Contact</th>
      <th>Action</th>
      </tr>
      </thead>
      <tbody>
      @foreach($rides as $ride)
      <tr>
      <td>{{ $ride->from }}</td>
      <td>{{ $ride->to }}</td>
      <td>{{ $ride->travel_date }}</td>
      <td>{{ $ride->pickup_time }}</td>
      <td>₹{{ $ride->fare }}</td>
      <td>{{ $ride->available_seats }}</td>
      <td>{{ $ride->first_name }} {{ $ride->last_name }}</td>
      <td>{{ $ride->contact_number }}</td>
      <td>
      @if(auth()->check())
      <form action="{{ route('book.ride.seat') }}" method="POST"
      style="display: flex; align-items: center; gap: 8px;">
      @csrf
      <input type="hidden" name="ride_id" value="{{ $ride->id }}">
      <input type="number" name="seats" min="1" max="{{ $ride->available_seats }}" placeholder="Seats" required
      style="width: 60px;">
      <button type="submit">Book</button>
      </form>
      @else
      <a href="{{ route('passenger.login') }}">
      <button style="padding: 6px 12px; background: #007bff; color: white; border: none; border-radius: 4px;">
      Login to Book
      </button>
      </a>
      @endif
      </td>

      </tr>
    @endforeach
      </tbody>
    </table>
    @else
    <p style="text-align:center;">No rides found matching your criteria.</p>
    @endif
    </section>
    @endif

    @if(isset($bookings) && count($bookings))
    <section class="form-section">
    <h2>Your Bookings</h2>
    <table class="rides-table">
      <thead>
      <tr>
      <th>From</th>
      <th>To</th>
      <th>Date</th>
      <th>Time</th>
      <th>Fare</th>
      <th>Seats Booked</th>
      <th>Driver Contact</th>
      <th>Action</th>
      </tr>
      </thead>

      <tbody>
      @foreach($bookings as $booking)
      <tr>
      <td>{{ $booking->ride->from }}</td>
      <td>{{ $booking->ride->to }}</td>
      <td>{{ $booking->ride->travel_date }}</td>
      <td>{{ $booking->ride->pickup_time }}</td>
      <td>₹{{ $booking->ride->fare }}</td>
      <td>{{ $booking->seats_booked }}</td>
      <td>{{ $booking->ride->contact_number }}</td>
      <td>
      <form action="{{ route('booking.cancel') }}" method="POST" onsubmit="return confirm('Are you sure?');">
      @csrf
      @method('DELETE')
      <input type="hidden" name="booking_id" value="{{ $booking->id }}">
      <button class="cancel" type="submit"
      style="background:#d9534f;color:white;padding:5px 10px;border:none;border-radius:4px;">
      Cancel
      </button>
      </form>
      </td>
      </tr>

    @endforeach
      </tbody>
    </table>
    </section>
    @endif

    @if(isset($pastBookings) && count($pastBookings))
    <section class="form-section">
    <h2>Past Bookings</h2>
    <table class="rides-table">
      <thead>
      <tr>
      <th>From</th>
      <th>To</th>
      <th>Date</th>
      <th>Time</th>
      <th>Fare</th>
      <th>Seats Booked</th>
      <th>Driver Contact</th>
      </tr>
      </thead>
      <tbody>
      @foreach($pastBookings as $booking)
      <tr>
      <td>{{ $booking->ride->from }}</td>
      <td>{{ $booking->ride->to }}</td>
      <td>{{ $booking->ride->travel_date }}</td>
      <td>{{ $booking->ride->pickup_time }}</td>
      <td>₹{{ $booking->ride->fare }}</td>
      <td>{{ $booking->seats_booked }}</td>
      <td>{{ $booking->ride->contact_number }}</td>
      </tr>
    @endforeach
      </tbody>
    </table>
    </section>
    @endif


  </main>

  <!-- Scripts -->
  <script src="{{ asset('js/book-ride.js') }}"></script>
@endsection