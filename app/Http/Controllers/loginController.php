<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserInformation;
use Illuminate\Support\Str;   // ✅ Import Str helper
use Illuminate\Support\Facades\Log;


class loginController extends Controller
{
      public function showLogin()
        {
             return view('phone-number');;
        }

        /* ---------- 2. Handle phone + captcha, send OTP ---------- */
        public function sendOtp(Request $request)
        {
            $request->validate([
                'phone'   => ['required', 'digits:10'],
            ]);
            //    print_r($request->all());
            //    exit();

            /* 2-a) generate & store OTP */
            $otp = random_int(1000, 9999);        // 4-digit
            Session::put([
                'otp'          => $otp,
                'phone_number' => $request->phone,
                'otp_expires'  => now()->addMinutes(5),   // expire in 5 min
                'otp_attempts' => 0,                      // rate-limiting guard
            ]);

            // Log OTP generation (⚠️ don't log actual OTP in production!)
            Log::info('OTP generated and stored', [
                'phone' => $request->phone,
                'expires_at' => Session::get('otp_expires'),
            ]);

            User::firstOrCreate([
            'phone' => $request->phone
            ]);

            /* 2-b) TODO: actually send the OTP via SMS here */
            // SmsService::send($request->phone, "Your OTP is {$otp}");

            /* 2-c) redirect to form */
            return redirect()->route('verifyOtp')
                            ->with('status', 'OTP sent successfully!');
        }

        /* ---------- 3. Show OTP input form ---------- */
        public function showVerifyForm()
        {
            if (! Session::has('otp') || ! Session::has('phone_number')) {
                return redirect()->route('login-otp')
                                ->withErrors(['general' => 'Please request an OTP first.']);
            }
            /* ⬇ NEW — pull the OTP out for dev‑time display */
        $otp = Session::get('otp');           // 4‑digit code
        $phone = Session::get('phone_number');

        return view('otp', compact('otp', 'phone'));
        }

        /* ---------- 4. Check the OTP ---------- */
        public function checkOtp(Request $request)
        {
            $request->validate([
                'otpvalue' => ['required', 'digits:4'],
            ]);
            // print_r($request->all());
            //     exit();

            /* rate-limit: 5 tries max */
            if (Session::increment('otp_attempts') > 5) {
                //Log for more then 5 times attempts otp
                    Log::warning('Too many OTP attempts', [
                        'phone' => Session::get('phone_number')
                    ]);

                Session::forget(['otp', 'otp_expires', 'otp_attempts']);
                return redirect()->route('login')
                                ->withErrors(['otpvalue' => 'Too many attempts. Request a new OTP.']);
            }

            /* expiry check */
            if (now()->greaterThan(Session::get('otp_expires'))) {
             //Log for OTP Expired
                Log::warning('OTP expired', [
                    'phone' => Session::get('phone_number')
                ]);

                Session::forget(['otp', 'otp_expires', 'otp_attempts']);
                return redirect()->route('login')
                                ->withErrors(['otpvalue' => 'OTP expired. Request a new one.']);
            }

            /* match check */
            if ((int) $request->otpvalue !== (int) Session::get('otp')) {
             /* log for mismatch OTP */
                Log::warning('Incorrect OTP entered', [
                    'phone' => Session::get('phone_number'),
                    'entered' => $request->otpvalue,
                ]);

                return back()->withErrors(['otpvalue' => 'Incorrect OTP'])->withInput();
            }
            //Get details of user
            $user = User::where('phone', Session::get('phone_number'))->first();

            if (! $user) {
                Log::error('User not found after OTP verification', [
                    'phone' => Session::get('phone_number')
                ]);
                return redirect()->route('login')
                    ->withErrors(['otpvalue' => 'Something went wrong.']);
            }
               //Session::put('is_verified', true);

                Log::info('User OTP verified successfully', [
                    'user_id' => $user->user_id,
                    'phone' => $user->phone,
                ]);
             // check profile completeness
            if (empty($user->name) || empty($user->state)) {
                 Session::put('otp_verified', true);
                return redirect()->route('userInformation')
                                ->with('status', 'Please complete your profile before continuing.');
            } else {
            Session::put('is_verified', true);
            /* success */
            Session::put('user_id', $user->user_id);
            Session::put('verified_phone', Session::get('phone_number'));
            Session::forget(['otp', 'otp_expires', 'otp_attempts']);  // one-time use

            return redirect()->route('Dashboard')
                            ->with('status', 'You are now logged in!');
            }
        }

        public function showuserInformationForm()
            {

                $phone = Session::get('phone_number');
                $user = User::where('phone', $phone)->first();

                return view('user-information', compact('user'));
            }

          public function saveInformation(Request $request)
            {
                $request->validate([
                    'name'  => 'required|string|max:255',
                    'state' => 'required|string|max:255',
                ]);

                $phone = Session::get('phone_number');
                $user  = User::where('phone', $phone)->first();

                if (!$user) {
                    Log::error('User not found while saving profile', ['phone' => $phone]);
                    return redirect()->back()->withErrors(['error' => 'User not found.']);
                }

                // Generate random password
                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789@#$!';
                $password   = substr(str_shuffle(str_repeat($characters, 8)), 0, 8);

                // Generate user_id
                // status 1=customer, sttus 2=service provider status 3=superadmin
                $firstWord = strtoupper(strtok($request->name, ' '));
                $yearMonth = date('Ymd');
                $status    = '1';
                $user_role = 'customer';

                do {
                    $randPart = strtoupper(Str::random(2));
                    $userId   = '@' . $firstWord . $randPart . $yearMonth;
                } while (User::where('user_id', $userId)->exists());

                DB::beginTransaction();

                try {
                    // Update users table
                    $user->update([
                        'name'      => $request->name,
                        'state'     => $request->state,
                        'user_id'   => $userId,
                        'password'  => md5($password),
                        'status'    => $status,
                        'user_roll' => $user_role,
                    ]);

                    // Insert into user_information table
                    UserInformation::create([
                        'user_id' => $userId,
                        'phone'   => $phone,
                        'name'    => $request->name,
                        'state'   => $request->state,
                    ]);

                    DB::commit();

                    // ✅ Verified ONLY after both succeed
                    Session::put('is_verified', true);
                    Session::put('user_id', $userId);

                    Log::info('User profile verified successfully', [
                        'user_id' => $userId,
                        'phone'   => $phone,
                    ]);

                    return redirect()->route('Dashboard')
                        ->with('status', 'Profile updated successfully!');

                } catch (\Exception $e) {
                    DB::rollBack();

                    Log::error('Profile update failed', [
                        'phone' => $phone,
                        'error' => $e->getMessage(),
                    ]);

                    return redirect()->route('userInformation')
                        ->with('error', 'Something went wrong. Please try again.');
                }
            }
}
