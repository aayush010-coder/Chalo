@extends('layouts.app') {{-- or your main layout --}}

@section('content')
<div class="ride-results">
  <h2>Available Rides</h2>
  @if(count($rides) > 0)
    @foreach($rides as $ride)
      <div class="ride-card">
        <p><strong>From:</strong> {{ $ride->from }}</p>
        <p><strong>To:</strong> {{ $ride->to }}</p>
        <p><strong>Date:</strong> {{ $ride->travel_date }}</p>
        <p><strong>Time:</strong> {{ $ride->pickup_time }}</p>
        <p><strong>Seats:</strong> {{ $ride->available_seats }}</p>

        @if(Auth::check())
          <form action="{{ route('book.ride.direct') }}" method="POST">
            @csrf
            <input type="hidden" name="ride_id" value="{{ $ride->id }}">
            <input type="hidden" name="seats" value="1">
            <button type="submit" class="book-btn">Book</button>
          </form>
        @else
          <a href="{{ route('passenger.login') }}" class="book-btn">Login to Book</a>
        @endif
      </div>
    @endforeach
  @else
    <p>No rides available for your search.</p>
  @endif
</div>
@endsection
