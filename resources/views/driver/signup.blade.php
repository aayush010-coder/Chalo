<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Driver Signup | Chalo</title>
  <link rel="stylesheet" href="{{ asset('css/driver_signup.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="signup-wrapper">
    <div class="signup-card">
      <h2>Create Driver Account</h2>
      <p class="tagline">Join Chalo. Drive and Earn with Ease.</p>
      
      <form action="/driver/signup" method="POST">
        @csrf  <!-- CSRF Token added here -->

        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="name" placeholder="Full Name" required />
        </div>
        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Email Address" required />
        </div>
        <div class="input-group">
          <i class="fas fa-phone"></i>
          <input type="tel" name="phone" placeholder="Phone Number" required />
        </div>
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required />
        </div>
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="confirm_password" placeholder="Confirm Password" required />
        </div>
        
        <div class="actions">
          <button type="submit">Sign Up</button>
          <a href="{{ route('driver.login') }}" class="login-link">Already have an account? Login</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
