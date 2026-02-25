<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Chalo Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white h-screen shadow-lg">
        <div class="p-6 flex items-center justify-center">
    <img src="{{ asset('image/logo.png') }}" alt="Chalo Logo" class="h-20 w-auto">
</div>

        <nav class="mt-6">
            <a href="{{ route('admin.dashboard') }}"
                class="block py-2 px-6 text-gray-700 hover:bg-blue-100">Dashboard</a>
            <a href="{{ route('admin.passengers') }}"
                class="block py-2 px-6 text-gray-700 hover:bg-blue-100">Passengers</a>
            <a href="{{ route('admin.drivers') }}"
                class="block py-2 px-6 text-gray-700 hover:bg-blue-100">Drivers</a>
            <a href="{{ route('admin.rides') }}"
                class="block py-2 px-6 text-gray-700 hover:bg-blue-100">Rides</a>
            <a href="{{ route('admin.bookings') }}"
                class="block py-2 px-6 text-gray-700 hover:bg-blue-100">Bookings</a>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1">
    <!-- Header Bar -->
    <header class="bg-white shadow px-8 py-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">Admin Panel</h2>
    </header>


        <!-- Page Content -->
        <div class="p-8">
            @yield('content')
        </div>
    </main>

</body>
</html>
