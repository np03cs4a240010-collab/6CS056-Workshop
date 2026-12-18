<nav class="bg-gray-900 px-4 py-4 text-white sm:px-6 lg:px-8">
    <div class="mx-auto flex max-w-6xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-semibold text-white hover:text-blue-300">Training Institute</a>

        @guest
            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">Register</a>
                <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">Login</a>
            </div>
        @endguest

        @auth
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <a href="{{ route('courses.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                    Students
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">Log Out</button>
                </form>
            </div>
        @endauth
    </div>
</nav>
