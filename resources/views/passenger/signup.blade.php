<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Passenger Signup | Chalo</title>
  <link rel="stylesheet" href="{{ asset('css/passenger_signup.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <div class="container">
    <div class="signup-box">
      <h2>Create Passenger Account</h2>
      <p class="subtitle">Join Chalo. Book Rides and Explore Comfort.</p>

      {{-- Success Message --}}
      @if (session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
      @endif

      {{-- Validation Errors --}}
      @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('passenger.signup.submit') }}" method="POST">
        @csrf

        <div class="input-box">
          <i class="fas fa-user"></i>
          <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required />
        </div>

        <div class="input-box">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required />
        </div>

        <div class="input-box">
          <i class="fas fa-phone"></i>
          <input type="tel" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" pattern="[0-9]{10}" required />
        </div>

        <div class="input-box">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required />
        </div>

        <div class="input-box">
          <i class="fas fa-lock"></i>
          <input type="password" name="password_confirmation" placeholder="Confirm Password" required />
        </div>

        <button type="submit" class="signup-btn">Sign Up</button>
        <p class="login-link">Already have an account? <a href="{{ route('passenger.login') }}">Login</a></p>
      </form>
    </div>
  </div>
</body>
</html>
