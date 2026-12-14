
<nav class="bg-gray-900 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

            <a href="{{ url('/') }}"
               class="text-xl font-bold tracking-wide">
                Training Institute
            </a>

            <div class="flex items-center gap-6">

                <a href="{{ url('/students') }}"
                   class="{{ request()->is('students*') ? 'text-blue-400 font-semibold' : 'hover:text-blue-400' }} transition">
                    Students
                </a>

                <a href="{{ url('/courses') }}"
                   class="{{ request()->is('courses*') ? 'text-blue-400 font-semibold' : 'hover:text-blue-400' }} transition">
                    Courses
                </a>

            </div>
        </div>
    </div>
</nav>
