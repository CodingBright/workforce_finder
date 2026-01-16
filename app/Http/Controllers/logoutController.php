<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class logoutController extends Controller
{
     public function logout(Request $request)
        {
            // Clear only your custom session values
            Session::forget(['is_verified', 'verified_phone']);

            // Optionally clear everything:
            // Session::flush();

            return redirect('/')->with('status', 'You have been logged out.');
        }
}
