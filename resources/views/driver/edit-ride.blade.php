@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/publish-ride.css') }}">
@endpush

@section('title', 'Edit Ride')

@section('content')
<section class="ride-publish-section">
  <div class="form-container">
    <h2>Edit Ride Details</h2>

    @if ($errors->any())
      <div class="success-message" style="background-color: #f8d7da; color: #842029; border-left-color: #842029;">
        <ul style="list-style: none; padding-left: 0;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('driver.ride.update', $ride->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-section">
        <h3>Travel Details</h3>
        <div class="form-row">
          <input type="text" name="from" placeholder="From (Source)" value="{{ old('from', $ride->from) }}" required />
          <input type="text" name="to" placeholder="To (Destination)" value="{{ old('to', $ride->to) }}" required />
        </div>
        <div class="form-row">
          <input type="text" name="pickup_point" placeholder="Pickup Point" value="{{ old('pickup_point', $ride->pickup_point) }}" required />
          <input type="time" name="pickup_time" value="{{ old('pickup_time', $ride->pickup_time) }}" required />
          <input type="date" name="travel_date" value="{{ old('travel_date', $ride->travel_date) }}" required />
        </div>
        <div class="form-row">
          <input type="number" name="fare" placeholder="Travel Fare (₹)" value="{{ old('fare', $ride->fare) }}" required />
          <input type="number" name="available_seats" placeholder="Available Seats" value="{{ old('available_seats', $ride->available_seats) }}" required />
        </div>
      </div>

      <div class="form-button">
        <button type="submit">Update Ride</button>
        <a href="{{ route('driver.publish.ride') }}" class="btn-edit" style="background-color: gray; margin-left: 10px;">Cancel</a>
      </div>
    </form>
  </div>
</section>
@endsection
