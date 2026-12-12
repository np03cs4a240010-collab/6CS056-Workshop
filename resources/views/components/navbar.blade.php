<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>

    @guest
        <div>
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        </div>
    @endguest

    @auth
        <div>
            <a href="{{ route('courses.index') }}"
                class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
                class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline-form">
                @csrf
                <button type="submit" class="btn">Log Out</button>
            </form>
        </div>
    @endauth
</nav>
