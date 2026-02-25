<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Driver;  // ✅ Sahi model ka path
use App\Models\Ride;
use App\Models\Booking;


class AdminController extends Controller
{
    public function passengers()
    {
        $passengers = User::paginate(10);
        return view('admin.passengers', compact('passengers'));
    }

    public function deletePassenger($id)
    {
        $passenger = User::findOrFail($id);
        $passenger->delete();

        return redirect()->back()->with('success', 'Passenger deleted successfully.');
    }
    public function drivers()
    {
        $drivers = Driver::paginate(10);
        return view('admin.drivers', compact('drivers'));
    }

    public function showRides()
    {
        $rides = Ride::with(['driver', 'passenger'])->get(); // relations agar defined ho
        return view('admin.rides', compact('rides'));
    }
    public function showBookings()
    {
        $bookings = Booking::with(['passenger', 'driver', 'ride'])->get(); // Relationships ho to

        return view('admin.bookings', compact('bookings'));
    }
   

}
