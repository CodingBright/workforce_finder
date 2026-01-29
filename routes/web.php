 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\userController;
use App\Http\Controllers\profileeditController;
use App\Http\Controllers\logoutController;
use App\Http\Controllers\registrationController;

/* ############################# Login with OTP Start ################################*/
Route::get('/phone-number',  [LoginController::class, 'showLogin'])->name('login-otp');
Route::post('/phone-number', [LoginController::class, 'sendOtp'])->name('sendOtp');
Route::get('/verify-otp',    [LoginController::class, 'showVerifyForm'])->name('verifyOtp');
Route::post('/verify-otp',   [LoginController::class, 'checkOtp'])->name('chackOtp');

/* #############################  Customer Registration ################################*/
Route::get('/register',    [registrationController::class, 'register'])->name('userRegistration');
Route::post('/register',    [registrationController::class, 'useregisreationdetails'])->name('userRegistration');
// Route::get('/register', function () {
//     return view('register');
// });

Route::get('/logout', [logoutController::class, 'logout'])->name('logout');

/* ---------- User Info Routes (OTP verified only) ---------- */
Route::middleware('otp.verified')->group(function () {
    Route::get('/user-info',  [LoginController::class, 'showuserInformationForm'])->name('userInformation');
    Route::post('/user-info', [LoginController::class, 'saveInformation'])->name('saveInformation');
});

/* ---------- Dashboard Routes (Fully verified only) ---------- */
Route::middleware('user.verified')->group(function () {
Route::get('/dashboard', [userController::class, 'dashboard'])->name('Dashboard');
    // ✅ you can add more routes here later
});

/*  ############################# Dasgboard End #########################################*/

Route::view('/user-dashboard', 'pages.dashboard')
     ->name('user.dashboard');

Route::get('/', function () {
    return view('index');
});


Route::get('/signin', function () {
    return view('login');
});


// Login with phone number
// Route::get('/phone-number', function () {
//     return view('phone-number');
// });

// OTP Verification
// Route::get('/verify-otp', function () {
//     return view('otp');
// });
//about

Route::get('/about', function () {
    return view('about');
});
//help
Route::get('/help', function () {
    return view('help');
});
// Route::get('/dashboard', function () {
//     return view('dashboard');
// });
// view details of any particular user details
Route::view('/user-details', 'pages.user-details')
     ->name('user.details');

// view details of any particular user details
Route::get('/info', function () {
    return view('info');
});

//view call details
Route::get('/call', function () {
    return view('call');
});

//Edit Profile
Route::get('/edit-profile', function () {
    return view('pages/edit-profile');
});
//edit profile
Route::get('/edit-info', function () {
    return view('edit-info');
});

// Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
// Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::post('/upload-profile-image', [ProfileEditController::class, 'profilestore'])->name('profile.upload');
Route::post('/update-user-information', [ProfileEditController::class, 'userInformation'])->name('user.information');

// routes/web.php
Route::get('/profile/modal/{section}', function ($section) {
    abort_unless(in_array($section,['details','about']), 404);
    $user = auth()->user();
    $view = $section === 'details'
          ? 'profile.modals._details'
          : 'profile.modals._about';
    return view($view, compact('user'));
})->name('profile.modal');
