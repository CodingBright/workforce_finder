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
				 @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
              @endif

              @if(session('error'))
                  <div class="alert alert-danger">
                      {{ session('error') }}
                  </div>
              @endif
				<div class="wrap-login100 p-l-110 p-r-110 p-t-33 p-b-33">
					<div>
						<span class="login100-form-title p-b-3">
							User Details
						</span>
					</div>
					<form class="login100-form validate-form flex-sb flex-w" action="{{ route('saveInformation') }}" method="post">
                        @csrf
						<div class="p-t-13 p-b-9">
							<span class="txt1">
								Name
							</span>
						</div>
						<div class="wrap-input100 validate-input" data-validate = "Username is required">
							<input class="input100 input-reg" type="text" value="{{ old('name')}}" name="name" required>
						</div>
						<span class="text-danger">
									@error('username')
										{{ $message}}
									@enderror
							</span>
                       
                        <div class="p-t-13 p-b-9">
							<span class="txt1">
								State
							</span>
						</div>
						<div class="wrap-input100 validate-input" data-validate = "State is required">
							<input class="input100 input-reg" type="text" name="state" >
						</div>
						<span class="text-danger">
							@error('state')
								{{ $message}}
							@enderror
						</span>

						<div class="container-login100-form-btn m-t-17">
							<button class="login100-form-btn" type="submit">
								Submit
							</button>
						</div>
                    </form>
					<div class="w-full text-center p-t-5">
						<span class="txt2">
							Already registered ?
						</span>

						<a href="{{ asset('/signin') }}" class="txt2 bo1">
							Sign In
						</a>
					</div>
					
				</div>
			</div>
		</div>


		<div id="dropDownSelect1"></div>

	</body>
</html>
