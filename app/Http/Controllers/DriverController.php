<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use Illuminate\Http\Request;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function showSignupForm()
    {
        return view('driver.signup');
    }

    public function showLoginForm()
    {
        return view('driver.login');
    }

    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:drivers',
            'phone' => 'required',
            'password' => 'required|min:6|same:confirm_password',
            'confirm_password' => 'required'
        ]);

        $driver = new Driver();
        $driver->name = $request->name;
        $driver->email = $request->email;
        $driver->phone = $request->phone;
        $driver->password = Hash::make($request->password);
        $driver->save();

        session(['driver_id' => $driver->id]);

        return redirect('/publish-ride');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $driver = Driver::where('email', $request->email)->first();

        if ($driver && Hash::check($request->password, $driver->password)) {
            session(['driver_id' => $driver->id]);
            return redirect('/publish-ride');
        } else {
            return back()->with('error', 'Invalid credentials. Please try again.');

        }
    }

    public function publishRide(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'contact_number' => 'required|string',
            'email' => 'required|email',
            'car_model' => 'required|string',
            'car_number_plate' => 'required|string',
            'car_color' => 'required|string',
            'from' => 'required|string',
            'to' => 'required|string',
            'pickup_point' => 'required|string',
            'pickup_time' => 'required',
            'travel_date' => 'required|date',
            'fare' => 'required|numeric',
            'available_seats' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        if (!session()->has('driver_id')) {
            return redirect()->route('driver.login')->with('error', 'Please login first.');
        }

        Ride::create([
            'driver_id' => session('driver_id'),
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'car_model' => $request->car_model,
            'car_number_plate' => $request->car_number_plate,
            'car_color' => $request->car_color,
            'from' => $request->from,
            'to' => $request->to,
            'pickup_point' => $request->pickup_point,
            'pickup_time' => $request->pickup_time,
            'travel_date' => $request->travel_date,
            'fare' => $request->fare,
            'available_seats' => $request->available_seats,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Ride published successfully!');
    }
    public function showPublishRideForm()
    {
        if (!session()->has('driver_id')) {
            return redirect()->route('driver.login')->with('error', 'Please login first.');
        }

        // Get the logged-in driver's rides
        $rides = Ride::with('bookings')->where('driver_id', session('driver_id'))->latest()->get();

        $driver = \App\Models\Driver::find(session('driver_id'));

        $driver = \App\Models\Driver::find(session('driver_id'));
        return view('driver.publish-ride', compact('rides', 'driver'));

    }
    // ✏️ Show Edit Ride Form
    public function editRide($id)
    {
        $ride = Ride::where('id', $id)->where('driver_id', session('driver_id'))->firstOrFail();
        return view('driver.edit-ride', compact('ride'));
    }

    // 💾 Update Ride after Edit
    public function updateRide(Request $request, $id)
    {
        $ride = Ride::where('id', $id)->where('driver_id', session('driver_id'))->firstOrFail();

        $request->validate([
            'from' => 'required|string',
            'to' => 'required|string',
            'pickup_point' => 'required|string',
            'pickup_time' => 'required',
            'travel_date' => 'required|date',
            'fare' => 'required|numeric',
            'available_seats' => 'required|integer',
        ]);

        $ride->update($request->only([
            'from',
            'to',
            'pickup_point',
            'pickup_time',
            'travel_date',
            'fare',
            'available_seats'
        ]));

        return redirect()->route('driver.publish.ride')->with('success', 'Ride updated successfully.');
    }

    // ❌ Delete Ride
    public function deleteRide($id)
    {
        $ride = Ride::where('id', $id)->where('driver_id', session('driver_id'))->firstOrFail();
        $ride->delete();

        return redirect()->back()->with('success', 'Ride deleted successfully.');
    }

    public function logout(Request $request)
    {
        Auth::guard('driver')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/'); // or redirect to homepage
    }


}
