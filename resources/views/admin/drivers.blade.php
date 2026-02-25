@extends('layouts.admin')

@section('content')
  <h1 class="text-2xl font-bold mb-6">All Drivers</h1>

  <div class="overflow-x-auto bg-white rounded shadow p-4">
    <table class="w-full table-auto border-collapse">
      <thead>
        <tr class="bg-gray-100 text-left">
          <th class="p-3 border-b">#</th>
          <th class="p-3 border-b">Name</th>
          <th class="p-3 border-b">Email</th>
          <th class="p-3 border-b">Phone</th>
        </tr>
      </thead>
      <tbody>
        @forelse($drivers as $index => $driver)
          <tr class="border-b hover:bg-gray-50">
            <td class="p-3">{{ $drivers->firstItem() + $index }}</td>
            <td class="p-3">{{ $driver->name }}</td>
            <td class="p-3">{{ $driver->email }}</td>
            <td class="p-3">{{ $driver->phone ?? 'N/A' }}</td>
          </tr>
        @empty
          <tr>
            <td class="p-3 text-center text-gray-500" colspan="5">No drivers found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-4">
      {{ $drivers->links() }}
    </div>
  </div>
@endsection
