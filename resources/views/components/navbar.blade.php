<nav class="bg-gray-900 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

            <a href="{{ url('/') }}" class="text-xl font-bold tracking-wide">
                Training Institute
            </a>

            <div class="flex items-center gap-6">

                @guest
                    <a href="{{ url('/register') }}"
                       class="hover:text-blue-400 transition">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="hover:text-blue-400 transition">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="{{ request()->routeIs('courses.*') ? 'text-blue-400 font-semibold' : 'hover:text-blue-400' }} transition">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="{{ request()->routeIs('students.*') ? 'text-blue-400 font-semibold' : 'hover:text-blue-400' }} transition">
                        Students
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>
