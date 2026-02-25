<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPassengers = User::count();
        $totalDrivers = Driver::count();
        $totalRides = Ride::count();
        $totalBookings = Booking::count();

        return view('admin.dashboard', compact('totalPassengers', 'totalDrivers', 'totalRides', 'totalBookings'));
    }
}
