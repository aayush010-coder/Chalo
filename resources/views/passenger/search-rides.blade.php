@extends('layouts.app') <!-- Or your actual layout path -->

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/search-rides.css') }}">
@endpush

@section('content')
  <div class="container py-4">
    <h2 class="mb-4 text-center">🚗 Search Results</h2>

    <div class="alert alert-info text-center">
    Searching for: <strong>{{ $from }}</strong> to <strong>{{ $to }}</strong> on <strong>{{ $date }}</strong>
    </div>

    @if(count($rides) > 0)
    <div class="table-responsive mt-4">
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-primary">
      <tr>
      <th>From → To</th>
      <th>Date</th>
      <th>Time</th>
      <th>Pickup Point</th>
      <th>Available Seats</th>
      <th>Fare (₹)</th>
      <th>Driver</th>
      <th>Contact</th>
      <th>Action</th>
      </tr>
      </thead>
      <tbody>
      @foreach($rides as $ride)
      <tr>
      <td><strong>{{ $ride->from }} → {{ $ride->to }}</strong></td>
      <td>{{ $ride->travel_date }}</td>
      <td>{{ $ride->pickup_time }}</td>
      <td>{{ $ride->pickup_point }}</td>
      <td>{{ $ride->available_seats }}</td>
      <td>{{ $ride->fare }}</td>
      <td>{{ $ride->first_name }} {{ $ride->last_name }}</td>
      <td>{{ $ride->contact_number }}</td>
      <td>
      @if(Auth::check())
      <form action="{{ route('rides.public.book') }}" method="POST"
      onsubmit="return confirm('Are you sure you want to book this ride?');">
      @csrf
      <input type="hidden" name="ride_id" value="{{ $ride->id }}">
      <input type="hidden" name="seats" value="1"> <!-- Change if dynamic seat selection needed -->
      <button type="submit" class="btn btn-success btn-sm">Book</button>
      </form>
      @else
      <a href="{{ route('passenger.login', ['redirect_to' => request()->fullUrl()]) }}"
      class="btn btn-primary btn-sm">Book</a>
      @endif
      </td>

      </tr>
    @endforeach
      </tbody>
    </table>
    </div>
    @else
    <div class="alert alert-warning text-center mt-4">
    😔 No rides found for the selected route and date.
    </div>
    @endif

  </div>
@endsection