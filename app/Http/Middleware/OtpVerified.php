<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session; // ✅ correct import

class OtpVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {  
          if (! Session::get('otp_verified')) {
            return redirect()->route('login-otp')
                ->withErrors(['otp' => 'Please verify OTP first.']);
        }
        return $next($request);
    }
}
