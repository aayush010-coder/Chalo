@extends('layouts.admin')

@section('content')
  <h1 class="text-2xl font-bold mb-6">All Passengers</h1>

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
      @forelse($passengers as $index => $user)
      <tr class="border-b hover:bg-gray-50">
      <td class="p-3">{{ $passengers->firstItem() + $index }}</td>
      <td class="p-3">{{ $user->name }}</td>
      <td class="p-3">{{ $user->email }}</td>
      <td class="p-3">{{ $user->phone ?? 'N/A' }}</td>
      <td class="px-4 py-2">
      <form action="{{ route('admin.passengers.delete', $user->id) }}" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this passenger?');">
      @csrf
      @method('DELETE')
      <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700">
        Delete
      </button>
      </form>
      </td>
      </tr>
    @empty
      <tr>
      <td class="p-3 text-center text-gray-500" colspan="4">No passengers found.</td>
      </tr>
    @endforelse
    </tbody>
    </table>

    <div class="mt-4">
    {{ $passengers->links() }} <!-- Laravel pagination -->
    </div>
  </div>
@endsection