@extends('layouts.app')

@section('title', 'About Us')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush


@section('content')
    <!-- Mission Section -->
<section class="about-hero">
  <div class="overlay">
    <h1>
      <span class="our">OUR</span>
      <span class="mission">MISSION</span>
    </h1>
    <p class="handwritten">“ट्राफ़िक घटाओ, साथ बढ़ाओ — चलो, मिलके चलें!”</p>

    <a href="#join" class="mission-btn">Join the Mission</a>
  </div>
</section>



<!-- Champions Section -->
<!-- Champions of Our Success Story -->
<section class="success-champions">
  <div class="success-left">
    <h2>Champions of our success story</h2>
    <div class="underline"></div>
    <p>
      Chalo.com has come a long way since its humble beginning in 2025.
      With consistent effort and innovation, we’ve created a community-based platform
      for shared rides. As a brand and as a service, we strive to redefine how India travels.
    </p>
  </div>

  <div class="success-right">
    <div class="success-card">
      <img src="image/ayush.JPG" alt="Ayush Chaudhary" />
      <h4>Ayush Chaudhary</h4>
      <span>Founder</span>
    </div>
    <div class="success-card">
      <img src="image/ayush.JPG" alt="Arpan Chaudhari" />
      <h4>Arpan Chaudhari</h4>
      <span>Co-Founder</span>
    </div>
    <div class="success-card">
      <img src="image/ayush.JPG" alt="Krish Chaudhari" />
      <h4>Krish Chaudhari</h4>
      <span>Co-Founder</span>
    </div>
  </div>
</section>

<!-- Curious About Our Impacts -->
<section class="impact-section">
  <div class="impact-container">
    <h2>Curious about our impacts?</h2>
    <p class="impact-intro">We're not just a ride-sharing service — we're building a smarter, cleaner, and more affordable way to travel across India.</p>

    <div class="impact-cards">
      <div class="impact-card">
        <img src="image/leaf.png" alt="Green Environment" />
        <h3>Cleaner Bharat</h3>
        <p>By reducing vehicle count, we cut down air pollution and move toward a greener future.</p>
      </div>
      <div class="impact-card">
        <img src="image/traffic.png" alt="Less Traffic" />
        <h3>Kam Traffic, Zyada Comfort</h3>
        <p>Shared rides mean fewer cars on the road — saving hours stuck in traffic jams.</p>
      </div>
      <div class="impact-card">
        <img src="image/money.png" alt="Cost Saving" />
        <h3>Paisa Bachao</h3>
        <p>Split fuel and toll costs easily. Riders save, and drivers earn more. Win-win!</p>
      </div>
    </div>
  </div>
</section>

<section class="about-benefits">
  <h2 class="section-title">Why Our Platform Matters</h2>

  <div class="benefit-cards">
    
    <!-- Passengers Section -->
    <div class="card passenger-card">
      <div class="icon">🧍‍♂️</div>
      <h3>Why Passengers Love Us</h3>
      <p>
        Our platform makes daily travel smarter, more affordable, and stress-free. 
        Whether you’re commuting to work, heading to college, or visiting family, 
        you can easily book a ride from nearby drivers. Say goodbye to long waits, 
        high fares, and overcrowded public transport. With real-time tracking, 
        secure payments, and verified drivers, passengers enjoy a safe and 
        comfortable journey — all while helping reduce traffic and pollution.
      </p>
    </div>

    <!-- Drivers Section -->
    <div class="card driver-card">
      <div class="icon">🚗</div>
      <h3>How Drivers Benefit</h3>
      <p>
        Drivers can turn their daily routes into opportunities. By sharing empty seats 
        in their car, they can earn extra income without changing their routine. 
        Our platform connects them with nearby passengers who need a ride in the same 
        direction. It’s simple, secure, and helps make every trip more meaningful. 
        Plus, drivers play a key role in reducing traffic congestion and promoting 
        sustainable travel.
      </p>
    </div>

  </div>
</section>
@endsection
