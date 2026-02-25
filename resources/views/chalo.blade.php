@extends('layouts.app')

@section('title', 'Home')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
@endpush

@section('content')
  <!-- Search Ride Section -->
  <section class="search-ride" id="searchRide">
    <div class="ride-form-creative" data-aos="zoom-in">
    <h2>Find a Ride, Share the Journey</h2>
    <p class="subtitle">Book affordable, real-time intercity travel</p>
    <form class="search-form" method="GET" action="{{ route('search.rides') }}">
      @csrf
      <div class="input-group">
      <i class="fas fa-map-marker-alt"></i>
      <input type="text" name="from" placeholder="From" required>
      </div>
      <div class="input-group">
      <i class="fas fa-map-pin"></i>
      <input type="text" name="to" placeholder="To" required>
      </div>
      <div class="input-group">
      <i class="fas fa-calendar-alt"></i>
      <input type="date" name="travel_date" required>
      </div>
      <div class="input-group">
      <i class="fas fa-clock"></i>
      <input type="time" name="pickup_time"> {{-- Optional --}}
      </div>
      <div class="search-btn-wrapper">
      <button type="submit">🔍 Search</button>
      </div>
    </form>

    </div>
  </section>

  <!-- Font Awesome for icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <!-- AOS scroll animation -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init();
  </script>


  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


  <!-- Font Awesome CDN for icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


  <!-- Top Routes -->
  <section class="top-routes" id="topRoutes" style="scroll-margin-top: 100px;">
    <div class="top-routes-header">
    <h2 class="section-title">Top Routes</h2>
    </div>

    <div class="content-grid">
    <div class="info-card">
      <img src="{{asset('image/pln-adj.jpg') }}" alt="Palanpur to Adalaj" class="route-image">
      <h3 class="badge">Palanpur → Adalaj</h3>
      <p>Approx. 120 km · 2.5h by road</p>
    </div>

    <div class="info-card">
      <img src="{{Asset('image/ahm-raj.jpg') }}" alt="Ahmedabad to Rajkot" class="route-image">
      <h3 class="badge">Iskon(Ahmedabad) → Rajkot</h3>
      <p>Approx. 210 km · 3.5h by road</p>
    </div>

    <div class="info-card">
      <img src="{{ Asset('image/ahm-bar.jpg') }}" alt="Ahmedabad to Baroda" class="route-image">
      <h3 class="badge">Ahmedabad → Baroda</h3>
      <p>Approx. 110 km · 2h by road</p>
    </div>
    </div>
  </section>


  <!-- Book Ride Section -->
  <section class="ride-section" data-aos="fade-up">
    <div class="ride-left">
    <h2>
      Book Your Ride<br>
      Save Your <span id="typed-text">Time</span>
    </h2>
    <p>Experience <strong>comfort, safety</strong>, and <strong>speed</strong> with our trusted ride partners.</p>

    @if(Auth::check())
    <a href="{{ route('book.ride') }}" class="ride-btn">
      <i class="fa-solid fa-car-side"></i> Book a ride
    </a>
    @else
    <a href="{{ route('passenger.login') }}" class="ride-btn">
      <i class="fa-solid fa-car-side"></i> Book a ride
    </a>
    @endif

    </div>

    <div class="ride-right">
    <div class="ride-image-wrapper">
      <img src="{{ asset('image/ride-share.png') }}" alt="Ride Share" />
      <div class="floating-card">
      <i class="fa-solid fa-shield-halved pulse-icon"></i>
      <div>
        <strong>Verified Drivers</strong>
        <p>Trusted · Rated · Background Checked</p>
      </div>
      </div>
    </div>
    </div>
  </section>




  <!--Provide ride section-->
  <!-- Provide a Ride Section -->
  <section class="ride-section1" data-aos="fade-up">
    <div class="ride-left1">
    <div class="ride-image-wrapper1">
      <img src="{{ Asset('image/publish-ride.jpg') }}" alt="Provide Ride">
      <div class="floating-card">
      <i class="fa-solid fa-money-bill-trend-up pulse-icon"></i>
      <div>
        <strong>Earn On Your Terms</strong>
        <p>Flexible, fair & fully in your control</p>
      </div>
      </div>
    </div>
    </div>

    <div class="ride-right1">
    <h2>
      Provide a Ride <br>
      Earn the <span class="highlight1">Fare</span>
    </h2>
    <p>
      Join our portal, offer safe and comfortable rides, and earn on your own schedule with full control.
    </p>

    <a href="{{ session()->has('driver_id') ? route('driver.publish.ride') : route('driver.login') }}"
      class="ride-btn1">
      <i class="fa-solid fa-bullhorn"></i> Publish a ride
    </a>
    </div>
  </section>




  <!--How it works ?-->

  <section class="how-it-works" id="howItWorks" style="scroll-margin-top: 100px;">
    <div class="how-it works-header">
    <h2 class="section-title">How it works</h2>
    </div>
    <div class="tab-buttons">
    <button class="tab-btn active" onclick="showTab('passenger')">For Passenger</button>
    <button class="tab-btn" onclick="showTab('driver')">For Driver</button>
    </div>
    <div class="how-it-works-content">
    <div id="passenger-content" class="passenger-section hidden">
      <div class="passenger-text">
      <h2>Ride Booking Steps for Passenger</h2>
      <ul>
        <li><strong>Register as a passenger:</strong> Login or sign up to your account.</li>
        <li><strong>Search a ride:</strong> Enter your departure and arrival locations.</li>
        <li><strong>Book a ride:</strong> Choose the ride that suits your time and budget.</li>
        <li><strong>Get approval:</strong> Wait for confirmation via message or email with travel details.</li>
      </ul>
      </div>

      <div class="passenger-video">
      <video controls poster="images/passenger-thumbnail.jpg">
        <source src="supreme.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
      </div>
    </div>

    <div id="driver-content" class="driver-section hidden">
      <div class="driver-text">
      <h2>Ride Publishing Steps for Driver</h2>
      <ul>
        <li><strong>Register as a driver:</strong> Login or sign up to your account.</li>
        <li><strong>Publish a ride:</strong> Enter your route, date, and time to offer a ride.</li>
        <li><strong>Accept ride requests:</strong> Approve passenger requests and confirm the trip.</li>
      </ul>
      </div>

      <div class="driver-video">
      <video controls poster="images/driver-thumbnail.jpg">
        <source src="supreme.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
      </div>
    </div>
    </div>


  </section>

  <!--Reviews-->

  <section class="reviews">
    <h3><i class="fa-solid fa-users"></i> Reviews of users</h3>
    <div class="swiper-container-wrapper">
    <div class="swiper myReviewSwiper">
      <div class="swiper-wrapper">
      <div class="swiper-slide">
        <div class="review-card">
        <img class="photo" src="https://randomuser.me/api/portraits/men/32.jpg" alt="User">
        <div class="name">Amit</div>
        <div class="review">"Great experience! Safe and on time."</div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="review-card">
        <img class="photo" src="https://randomuser.me/api/portraits/women/44.jpg" alt="User">
        <div class="name">Priya</div>
        <div class="review">"Very comfortable ride, highly recommend."</div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="review-card">
        <img class="photo" src="https://randomuser.me/api/portraits/men/54.jpg" alt="User">
        <div class="name">Rahul</div>
        <div class="review">"Driver was friendly and helpful."</div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="review-card">
        <img class="photo" src="https://randomuser.me/api/portraits/men/75.jpg" alt="User">
        <div class="name">Nikhil</div>
        <div class="review">"Affordable and reliable – highly impressed."</div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="review-card">
        <img class="photo" src="https://randomuser.me/api/portraits/women/68.jpg" alt="User">
        <div class="name">Sneha</div>
        <div class="review">"Driver was polite and ride was smooth."</div>
        </div>
      </div>
      </div>

      <!-- Controls -->
      <div class="swiper-pagination"></div>
    </div>
    </div>
  </section>


  <!--FAQs-->
  <section class="faq-section">
    <h3><i class="fa-solid fa-question-circle"></i> FAQs</h3>

    <div class="faq-container">
    <div class="faq-item">
      <button class="faq-question">
      How do I book a ride?
      <span class="faq-icon">+</span>
      </button>
      <div class="faq-answer">
      <p>To book a ride, simply enter your destination, choose a ride, and confirm the booking. You will receive
        driver details and tracking info.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
      Is my payment secure?
      <span class="faq-icon">+</span>
      </button>
      <div class="faq-answer">
      <p>Yes, we use industry-standard encryption and secure payment gateways to ensure your payment and personal
        information are safe.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
      Can I cancel my booking?
      <span class="faq-icon">+</span>
      </button>
      <div class="faq-answer">
      <p>You can cancel your booking within the allowed time frame without any charge. Late cancellations may incur
        a small fee.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
      What if the driver doesn't show up?
      <span class="faq-icon">+</span>
      </button>

      <div class="faq-answer">
      <p>We ensure backup options and instant support in such cases. You can rebook or contact support for a quick
        resolution.</p>
      </div>
    </div>
    </div>
  </section>

  <!--Trust&Safety-->

  <section class="trust-safety" id="trustSafety" style="scroll-margin-top: 100px;">
    <h3><i class="fa-solid fa-shield-halved"></i> Trust & Safety</h3>
    <div class="safety-grid">

    <div class="safety-card">
      <div class="safety-icon">
      <i class="fa-solid fa-user-shield"></i>
      </div>
      <h4>For Passengers</h4>
      <p>100% verified drivers, vehicle & document checks, background verification, and rated by passengers.</p>
    </div>

    <div class="safety-card">
      <div class="safety-icon">
      <i class="fa-solid fa-id-card-clip"></i>
      </div>
      <h4>For Drivers</h4>
      <p>100% verified passengers, ID and document checked, feedback system, and rated by drivers.</p>
    </div>

    </div>
  </section>

  <!--Benefits of ride share-->
  <section class="benefits-section" id="benefits" style="scroll-margin-top: 100px;">
    <h3><i class="fa-solid fa-hand-holding-heart"></i> Benefits of Sharing Rides</h3>
    <div class="benefits-grid">

    <div class="benefit-card">
      <div class="icon-container eco">
      <i class="fa-solid fa-leaf"></i>
      </div>
      <h4>Eco-friendly</h4>
      <p>Reduce carbon footprint and contribute to a cleaner environment.</p>
    </div>

    <div class="benefit-card">
      <div class="icon-container money">
      <i class="fa-solid fa-wallet"></i>
      </div>
      <h4>Save Money</h4>
      <p>Split travel costs and make commuting more affordable.</p>
    </div>

    <div class="benefit-card">
      <div class="icon-container social">
      <i class="fa-solid fa-users"></i>
      </div>
      <h4>Meet New People</h4>
      <p>Make connections, travel with others, and enjoy the journey.</p>
    </div>

    <div class="benefit-card">
      <div class="icon-container time">
      <i class="fa-solid fa-clock"></i>
      </div>
      <h4>Flexible Timings</h4>
      <p>Choose rides that match your schedule for convenience and comfort.</p>
    </div>

    </div>
  </section>
@endsection

@push('scripts')
  <script src="{{ asset('js/script.js') }}"></script>
@endpush