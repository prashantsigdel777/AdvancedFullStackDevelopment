<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">

    <div class="container">

        <a class="navbar-brand" href="{{ url('/') }}">
            Training Institute
        </a>

        <div class="navbar-nav align-items-center">

            @guest

                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                   href="{{ route('login') }}">
                    Login
                </a>

                <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                   href="{{ route('register') }}">
                    Register
                </a>

            @endguest

            @auth

                <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                   href="{{ route('students.index') }}">
                    Students
                </a>

                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                   href="{{ route('courses.index') }}">
                    Courses
                </a>

                <span class="navbar-text text-light mx-3">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="btn btn-outline-light btn-sm">
                        Logout
                    </button>

                </form>

            @endauth

        </div>

    </div>

</nav>