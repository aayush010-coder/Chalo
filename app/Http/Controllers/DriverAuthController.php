<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DriverAuthController extends Controller
{
    public function logout(Request $request)
    {
        // Clear session data
        $request->session()->forget('driver_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to home or login page
        return redirect('/')->with('success', 'Logged out successfully.');
    }
}
