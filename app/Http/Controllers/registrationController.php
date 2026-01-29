<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class registrationController extends Controller
{
    public function register()
        {
             return view('register');;
        }

    public function useregisreationdetails(Request $request)
        {
              $request->validate([
                'username' => 'required|string|max:255',
                'phone'    => 'required|digits:10',
                'pin'      => 'required|digits:6',
                'email'    => 'required|email|unique:users,email',
                'pass'     => 'required|min:6',
            ]);
        }
}
