<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Login</title>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<link rel="stylesheet" type="text/css" href="css/util.css">
		<link rel="stylesheet" type="text/css" href="css/main.css">
	</head>
	<body>

		<div class="limiter">
			<div class="container-login100" style="background-image: url('images/bg.jpg');">
				<div class="wrap-login100 p-l-110 p-r-110 p-t-33 p-b-33">
					<div>
						<span class="login100-form-title p-b-3">
							User Registration
						</span>
					</div>
					<form class="login100-form validate-form flex-sb flex-w"
                        action="{{ route('userRegistration') }}"
                        method="post">

                        @csrf

                        {{-- Name --}}
                        <div class="p-t-13 p-b-9">
                            <span class="txt1">Name</span>
                        </div>
                        <div class="wrap-input100">
                            <input class="input100 input-reg @error('username') is-invalid @enderror"
                                type="text"
                                name="username"
                                value="{{ old('username') }}">
                            <span class="focus-input100"></span>
                        </div>
                        @error('username')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        {{-- Phone --}}
                        <div class="p-t-13 p-b-9">
                            <span class="txt1">Phone Number</span>
                        </div>
                        <div class="wrap-input100">
                            <input class="input100 input-reg @error('phone') is-invalid @enderror"
                                type="number"
                                name="phone"
                                value="{{ old('phone') }}">
                            <span class="focus-input100"></span>
                        </div>
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        {{-- PIN --}}
                        <div class="p-t-13 p-b-9">
                            <span class="txt1">PIN Code Number</span>
                        </div>
                        <div class="wrap-input100">
                            <input class="input100 input-reg @error('pin') is-invalid @enderror"
                                type="number"
                                name="pin"
                                value="{{ old('pin') }}">
                            <span class="focus-input100"></span>
                        </div>
                        @error('pin')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        {{-- Email --}}
                        <div class="p-t-13 p-b-9">
                            <span class="txt1">Email Address</span>
                        </div>
                        <div class="wrap-input100">
                            <input class="input100 input-reg @error('email') is-invalid @enderror"
                                type="email"
                                name="email"
                                value="{{ old('email') }}">
                            <span class="focus-input100"></span>
                        </div>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        {{-- Password --}}
                        <div class="p-t-13 p-b-9">
                            <span class="txt1">Password</span>
                        </div>
                        <div class="wrap-input100">
                            <input class="input100 input-reg @error('pass') is-invalid @enderror"
                                type="password"
                                name="pass">
                            <span class="focus-input100"></span>
                        </div>
                        @error('pass')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        <div class="container-login100-form-btn m-t-17">
                            <button class="login100-form-btn">
                                Submit
                            </button>
                        </div>

                        <div class="w-full text-center p-t-5">
                            <span class="txt2">Already registered ?</span>
                            <a href="{{ asset('/signin') }}" class="txt2 bo1">Sign In</a>
                        </div>
                    </form>

				</div>
			</div>
		</div>


		<div id="dropDownSelect1"></div>

	</body>
</html>
