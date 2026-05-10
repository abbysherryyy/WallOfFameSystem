<nav class="navbar">
    <div class="navbar-left">
        <img src="{{ asset('images/LogoKPM.png') }}" alt="Logo" class="logo">
        <span class="system-name">Wall of Fame</span>
    </div>

    <ul class="navbar-links">
        @auth
            @if (Auth::user()->role === 'admin')
                <li><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                <li><a href="{{ url('/admin/achievements') }}">Achievements</a></li>
                <li><a href="{{ url('/competitions') }}">Upcoming</a></li>

            @elseif (Auth::user()->role === 'user')
                <li><a href="{{ url('/user/dashboard') }}">Dashboard</a></li>
                <li><a href="{{ url('/achievements') }}">Achievements</a></li>
                <li><a href="{{ url('/upcoming') }}">Upcoming</a></li>
                <li><a href="{{ url('/submit') }}">Submit</a></li>
            @endif

            <!-- Dropdown for name + logout -->
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    {{ Auth::user()->name }}
                    <span class="arrow">&#x25BC;</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" style="background: none; border: none; padding: 0; color: #002147; cursor: pointer;">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>

        @else
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/achievements') }}">Achievements</a></li>
            <li><a href="{{ url('/upcoming') }}">Upcoming</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('signup') }}">Sign Up</a></li>
        @endauth
    </ul>
</nav>
