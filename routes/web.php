<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PassengerController;



/*
|--------------------------------------------------------------------------
| 🌐 General Pages
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('chalo'));
Route::get('/about', fn() => view('about'));
Route::get('/contact', fn() => view('contact'));

/*
|--------------------------------------------------------------------------
| 🚗 Driver Routes
|--------------------------------------------------------------------------
*/
// Auth
Route::get('/driver/login', [DriverController::class, 'showLoginForm'])->name('driver.login');
Route::get('/driver/signup', [DriverController::class, 'showSignupForm'])->name('driver.signup');
Route::post('/driver/signup', [DriverController::class, 'signup']);
Route::post('/driver/login', [DriverController::class, 'login']);

// Publish Ride
Route::get('/driver/publish-ride', [DriverController::class, 'showPublishRideForm'])->name('driver.publish.ride');
Route::post('/driver/publish-ride', [DriverController::class, 'publishRide'])->name('driver.publish.ride.submit');

// Legacy redirect
Route::get('/publish-ride', fn() => redirect()->route('driver.publish.ride'));

// Ride edit/update/delete
Route::get('/driver/ride/{id}/edit', [DriverController::class, 'editRide'])->name('driver.ride.edit');
Route::put('/driver/ride/{id}', [DriverController::class, 'updateRide'])->name('driver.ride.update');
Route::delete('/driver/ride/{id}', [DriverController::class, 'deleteRide'])->name('driver.ride.delete');

/*
|--------------------------------------------------------------------------
| 🧳 Passenger Routes
|--------------------------------------------------------------------------
*/
// Auth
Route::get('/passenger/signup', [PassengerController::class, 'showSignup'])->name('passenger.signup');
Route::post('/passenger/signup', [PassengerController::class, 'signup'])->name('passenger.signup.submit');
Route::get('/passenger/login', [PassengerController::class, 'showLogin'])->name('passenger.login');
Route::post('/passenger/login', [PassengerController::class, 'login'])->name('passenger.login.submit');

// Book Ride
Route::get('/book-ride', [PassengerController::class, 'showBookRideForm'])->name('book.ride');
Route::post('/book-ride/search', [PassengerController::class, 'searchRides'])->name('book.ride.search');
Route::post('/book-ride/book', [PassengerController::class, 'bookSeat'])->name('book.ride.seat');

// Optional: Redirect GET access to /book-ride/search
Route::get('/book-ride/search', fn() => redirect()->route('book.ride'));

Route::delete('/booking/cancel', [PassengerController::class, 'cancelBooking'])->name('booking.cancel');

Route::get('/test-mail', [\App\Http\Controllers\TestMailController::class, 'send']);

Route::post('/passenger/logout', [PassengerController::class, 'logout'])->name('passenger.logout');

Route::get('/passenger/login', [PassengerController::class, 'showLogin'])->name('passenger.login');
Route::get('/book-ride', [PassengerController::class, 'showBookRideForm'])->name('book.ride');

Route::get('/search-rides', [PassengerController::class, 'searchRides'])->name('search.rides');
Route::post('/book-ride-direct', [PassengerController::class, 'bookSeatDirect'])->name('book.ride.direct');

Route::post('/book-seat', [PassengerController::class, 'bookSeat'])
    ->name('book.seat')
    ->middleware('auth');

use App\Http\Controllers\DriverAuthController;

Route::post('/driver/logout', [DriverAuthController::class, 'logout'])->name('driver.logout');

Route::middleware(['auth:driver'])->group(function () {
    Route::get('/driver/dashboard', [DriverController::class, 'dashboard']);
});

Route::get('/admin', function () {
    return view('admin.dashboard');
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/passengers', [AdminController::class, 'passengers'])->name('admin.passengers');
});

Route::get('/drivers', [AdminController::class, 'drivers'])->name('admin.drivers');

Route::get('/admin/rides', [App\Http\Controllers\AdminController::class, 'showRides'])->name('admin.rides');

Route::get('/admin/bookings', [AdminController::class, 'showBookings'])->name('admin.bookings');

Route::delete('/admin/passengers/{id}', [AdminController::class, 'deletePassenger'])->name('admin.passengers.delete');

