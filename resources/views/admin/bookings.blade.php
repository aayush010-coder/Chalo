@extends('layouts.admin')

@section('content')
<div class="p-4">
  <h2 class="text-2xl font-bold mb-4">All Bookings</h2>

  <div class="overflow-x-auto">
    <table class="min-w-full bg-white shadow-md rounded-lg">
      <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
        <tr>
          <th class="py-3 px-6 text-left">Booking ID</th>
          <th class="py-3 px-6 text-left">Passenger</th>
          <th class="py-3 px-6 text-left">Driver</th>
          <th class="py-3 px-6 text-left">Ride Info</th>
          
        </tr>
      </thead>
      <tbody class="text-gray-700">
        @foreach($bookings as $booking)
        <tr class="border-b border-gray-200 hover:bg-gray-100">
          <td class="py-3 px-6">{{ $booking->id }}</td>
          <td class="py-3 px-6">{{ $booking->passenger->name ?? 'N/A' }}</td>
          <td class="py-3 px-6">{{ $booking->driver->name ?? 'N/A' }}</td>
          <td class="py-3 px-6">
            {{ $booking->ride->from ?? '' }} → {{ $booking->ride->to ?? '' }}<br>
            {{ $booking->ride->ride_date ?? '' }}
          </td>
          
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
