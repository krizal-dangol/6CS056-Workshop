<nav class="flex flex-col gap-3 bg-gray-900 px-4 py-4 text-white sm:px-6 md:flex-row md:items-center md:justify-between">
    <a href="{{ url('/') }}" class="text-lg font-semibold">Training Institute</a>
    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-2">
        @auth
            <a href="{{ route('courses.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                Students
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-200 transition hover:bg-gray-800 hover:text-white sm:text-center">
                    Log Out
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                Login
            </a>
        @endguest
    </div>
</nav>