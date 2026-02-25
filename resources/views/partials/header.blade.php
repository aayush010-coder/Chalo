<!-- Header -->
<header>
    <div class="logo">
        <img src="{{ asset('image/logo.png') }}" alt="Chalo Logo" />

    </div>

    <div class="nav-center">
        <nav>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/about') }}">About</a></li>
                <li><a href="{{ url('/') }}#topRoutes">Routes</a></li>
                <li><a href="{{ url('/') }}#howItWorks">OurProcess</a></li>
                <li><a href="{{ url('/') }}#trustSafety">Safety</a></li>
                <li><a href="{{ url('/') }}#benefits">Benefits</a></li>
                <li><a href="{{ url('/contact') }}">ContactUs</a></li>
            </ul>
        </nav>
    </div>

    <div class="role-dropdown">
        @php
            $loggedInDriver = \App\Models\Driver::find(session('driver_id'));
        @endphp

        @if($loggedInDriver)
            {{-- Driver is logged in --}}
            <button class="login-signup-btn">
                <i class="fa-solid fa-user"></i> {{ $loggedInDriver->name }}
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="dropdown-content">
                <a href="{{ route('driver.logout') }}"
                    onclick="event.preventDefault(); document.getElementById('driver-logout-form').submit();">
                    Logout
                </a>
                <form id="driver-logout-form" action="{{ route('driver.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>

        @elseif(Auth::check())
            {{-- Passenger is logged in --}}
            <button class="login-signup-btn">
                <i class="fa-solid fa-user"></i> {{ Auth::user()->name }}
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="dropdown-content">
                <a href="{{ route('passenger.logout') }}"
                    onclick="event.preventDefault(); document.getElementById('passenger-logout-form').submit();">
                    Logout
                </a>
                <form id="passenger-logout-form" action="{{ route('passenger.logout') }}" method="POST"
                    style="display: none;">
                    @csrf
                </form>
            </div>

        @else
            {{-- Not logged in --}}
            <button class="login-signup-btn">
                <i class="fa-solid fa-chevron-down"></i> Login/Signup
            </button>
            <div class="dropdown-content">
                <a href="{{ route('driver.login') }}">As Driver</a>
                <a href="{{ route('passenger.signup') }}">As Passenger</a>
            </div>
        @endif
    </div>



</header>