@extends('layouts.admin')

@section('content')
    <div class="p-4">
        <h2 class="text-2xl font-semibold mb-4">All Rides</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">ID</th>
                        <th class="py-2 px-4">From</th>
                        <th class="py-2 px-4">To</th>
                        <th class="py-2 px-4">Pickup Point</th>
                        <th class="py-2 px-4">Date</th>
                        <th class="py-2 px-4">Pickup Time</th>
                        <th class="py-2 px-4">Travel Fare</th>
                        <th class="py-2 px-4">Driver</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rides as $ride)
                        <tr class="border-b">
                            <td class="py-2 px-4">{{ $ride->id }}</td>
                            <td class="py-2 px-4">{{ $ride->from }}</td>
                            <td class="py-2 px-4">{{ $ride->to }}</td>
                            <td class="py-2 px-4">{{ $ride->pickup_point }}</td>
                            <td class="py-2 px-4">{{ $ride->travel_date }}</td>
                            <td class="py-2 px-4">{{ $ride->pickup_time ?? 'N/A' }}</td>
                            <td class="py-2 px-4">{{ $ride->fare }}</td>
                            <td class="py-2 px-4">{{ $ride->driver->name ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
