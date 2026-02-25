<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Driver Login | Chalo</title>
  <link rel="stylesheet" href="{{ asset('css/driver_login.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="login-wrapper">
    <div class="login-card">
      <h2>Driver Login</h2>
      <p class="tagline">Drive Safe. Earn Smart. Ride with Chalo.</p>

      @if (session('error'))
  <div class="error-message" style="color: red; margin-bottom: 10px;">
    {{ session('error') }}
  </div>
@endif

      
      <form action="/driver/login" method="POST">
        @csrf  <!-- CSRF Token added here -->

        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Email Address" required />
        </div>
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required />
        </div>
        
        <div class="actions">
          <button type="submit">Login</button>
          <a href="#" class="forgot-link">Forgot Password?</a>
          <a href="{{ route('driver.signup') }}" class="signup-link">New User? Create Account</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
