<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Passenger Login | Chalo</title>
  <link rel="stylesheet" href="{{ asset('css/passenger_login.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <div class="container">
    <div class="login-box">
      <h2>Passenger Login</h2>
      <p class="subtitle">Welcome back! Please login to your account.</p>

      {{-- Login Errors --}}
      @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Success Flash (e.g., from signup) --}}
      @if (session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
      @endif

      <form action="{{ route('passenger.login.submit') }}" method="POST">
        @csrf

        <div class="input-box">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required />
        </div>

        <div class="input-box">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required />
        </div>

        <button type="submit" class="login-btn">Login</button>
        <p class="signup-link">Don’t have an account? <a href="{{ route('passenger.signup') }}">Sign Up</a></p>
      </form>
    </div>
  </div>
</body>
</html>
