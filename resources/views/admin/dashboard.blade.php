@extends('layouts.admin')

@section('content')
  <h1 class="text-3xl font-semibold mb-6">Admin Dashboard</h1>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white p-6 rounded shadow text-center">
      <h2 class="text-xl font-bold">Total Passengers</h2>
      <p class="text-3xl mt-2 text-blue-600">{{ $totalPassengers }}</p>
    </div>
    <div class="bg-white p-6 rounded shadow text-center">
      <h2 class="text-xl font-bold">Total Drivers</h2>
      <p class="text-3xl mt-2 text-green-600">{{ $totalDrivers }}</p>
    </div>
    <div class="bg-white p-6 rounded shadow text-center">
      <h2 class="text-xl font-bold">Total Rides</h2>
      <p class="text-3xl mt-2 text-yellow-600">{{ $totalRides }}</p>
    </div>
    <div class="bg-white p-6 rounded shadow text-center">
      <h2 class="text-xl font-bold">Total Bookings</h2>
      <p class="text-3xl mt-2 text-red-600">{{ $totalBookings }}</p>
    </div>
  </div>
@endsection
