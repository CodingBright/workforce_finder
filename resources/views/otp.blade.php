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
				<div class="wrap-login100 p-l-110 p-r-110 p-t-62 p-b-33">
					{{-- Debug helper — visible only in local/dev --}}
                @env('local')
                    <div style="margin-bottom:10px; color:#28a745; font-weight:bold;">
                        DEV‑ONLY: Your OTP is <span style="font-size:1.2em">{{ $otp }}</span>
                    </div>
                @endenv
					<div>
						<span class="login100-form-title p-b-3">
							 OTP Verification
						</span>
					</div>
					<form class="login100-form validate-form flex-sb flex-w" action="{{ route('chackOtp') }}" method="post">
                        @csrf
						<div class="p-t-31 p-b-9">
							<span class="txt1">
								Enter OTP
							</span>
						</div>
						
						<div class="wrap-input100 validate-input" data-validate = "otp Number is required">
							<input class="input100" type="number" name="otpvalue" >
							<span class="focus-input100"></span>
						</div>

						<div class="container-login100-form-btn m-t-17">
							<button class="login100-form-btn" type="submit">
								Submit
							</button>
						</div>

						<div class="w-full text-center p-t-55">
							
						</div>
					</form>
				</div>
			</div>
		</div>
		

		<div id="dropDownSelect1"></div>

	</body>
</html>