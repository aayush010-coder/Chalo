<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Models\Ride;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Booking;
use App\Mail\BookingCancelledPassengerMail;
use App\Mail\BookingCancelledDriverMail;

class PassengerController extends Controller
{
    // Show signup form
    public function showSignup()
    {
        return view('passenger.signup');
    }

    // Handle signup form submission
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|digits:10',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('passenger.login')->with('success', 'Signup successful! Please login.');
    }

    // Show login form
    public function showLogin()
    {
        return view('passenger.login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route('book.ride'); // you can change to any route like /passenger/home
        }

        return back()->withErrors([
            'email' => 'Invalid credentials. Please try again.',
        ]);
    }
    // 🚕 Show Book Ride Form
    public function showBookRideForm()
    {
        $passenger = auth()->user(); // Logged-in passenger

        $nameParts = explode(' ', $passenger->name);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';
        $middleName = isset($nameParts[2]) ? $nameParts[2] : '';

        $passengerDetails = [
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'last_name' => $lastName,
            'email' => $passenger->email,
            'phone' => $passenger->phone,
        ];

        $passengerId = auth()->id();
        $today = now()->toDateString();

        $bookings = Booking::where('passenger_id', $passengerId)
            ->whereHas('ride', fn($q) => $q->where('travel_date', '>=', $today))
            ->with('ride')->get();

        $pastBookings = Booking::where('passenger_id', $passengerId)
            ->whereHas('ride', fn($q) => $q->where('travel_date', '<', $today))
            ->with('ride')->get();

        return view('passenger.book-ride', [
            'bookings' => $bookings,
            'pastBookings' => $pastBookings,
            'rides' => [],
            'search' => [],
            'passengerDetails' => $passengerDetails
        ]);
    }


    // 🔍 Handle Ride Search
    public function searchRides(Request $request)
    {
        $request->validate([
            'from' => 'required|string',
            'to' => 'required|string',
            'travel_date' => 'required|date',
        ]);

        $rides = Ride::where('from', 'like', '%' . $request->input('from') . '%')
            ->where('to', 'like', '%' . $request->input('to') . '%')
            ->where('travel_date', $request->input('travel_date'))
            ->where('available_seats', '>', 0)
            ->orderBy('pickup_time')
            ->get();

        $isLoggedIn = Auth::check();

        return view('passenger.book-ride', [
            'rides' => $rides,
            'search' => $request->only(['from', 'to', 'travel_date']),
            'isLoggedIn' => $isLoggedIn,
        ]);
    }

    // 🚗 Book Seat
    public function bookSeat(Request $request)
    {
        $request->validate([
            'ride_id' => 'required|exists:rides,id',
            'seats' => 'required|integer|min:1'
        ]);

        $ride = Ride::find($request->input('ride_id'));

        if (!$ride) {
            return back()->with('error', 'Ride not found.');
        }

        if ($request->input('seats') > $ride->available_seats) {
            return back()->with('error', 'Not enough seats available.');
        }

        // Record booking
        \App\Models\Booking::create([
            'ride_id' => $ride->id,
            'passenger_id' => Auth::id(),
            'seats_booked' => $request->seats,
        ]);

        // Update available seats
        $ride->available_seats -= $request->seats;
        $ride->save();

        // Send confirmation to Passenger
        $user = Auth::user();
        // 📩 Email to Passenger
        Mail::send('emails.passenger_confirmation', [
            'name' => $user->name,
            'from' => $ride->from,
            'to' => $ride->to,
            'date' => $ride->travel_date,
            'time' => $ride->pickup_time,
            'pickup_point' => $ride->pickup_point,
            'seats' => $request->seats,

            // 🆕 Include these:
            'driver_name' => $ride->first_name . ' ' . $ride->last_name,
            'driver_contact' => $ride->contact_number,
            'driver_email' => $ride->email,
            'car_model' => $ride->car_model,
            'car_number_plate' => $ride->car_number_plate,
            'car_color' => $ride->car_color,
        ], function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Your Ride Booking is Confirmed');
        });



        // 📩 Email to Driver
        Mail::send('emails.driver_alert', [
            'driverName' => $ride->first_name,

            'passengerName' => $user->name,
            'passengerEmail' => $user->email,
            'passengerPhone' => $user->phone,

            'from' => $ride->from,
            'to' => $ride->to,
            'pickup_point' => $ride->pickup_point,
            'date' => $ride->travel_date,
            'time' => $ride->pickup_time,
            'seats' => $request->seats,
        ], function ($message) use ($ride) {
            $message->to($ride->email)
                ->subject('New Seat Booked on Your Ride');
        });


        return redirect()->route('book.ride')->with('success', 'Seats booked successfully!');
    }

    public function cancelBooking(Request $request)
    {
        $booking = Booking::with(['ride', 'passenger'])->findOrFail($request->booking_id);
        $ride = $booking->ride;

        // Update available seats
        $ride->available_seats += $booking->seats_booked;
        $ride->save();

        // Send mail to passenger
        \Mail::to($booking->passenger->email)->send(new BookingCancelledPassengerMail($booking));

        // Send mail to driver
        \Mail::to($ride->email)->send(new BookingCancelledDriverMail($booking));

        // Delete booking
        $booking->delete();

        return redirect()->back()->with('success', 'Booking cancelled and emails sent.');
    }

    // 🚪 Logout method
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully.');
    }

}