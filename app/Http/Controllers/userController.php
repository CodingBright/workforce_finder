<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserInformation;

class userController extends Controller
{
    public function dashboard(){
        $users = UserInformation::all(); // or ->paginate(9)

        return view('dashboard', compact('users'));
    }
}
