<x-layouts.app title="Course Details">

    <div class="max-w-3xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow p-6 sm:p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                Course Details
            </h1>

            <div class="space-y-4">

                <p class="text-gray-700">
                    <strong class="text-gray-900">Course ID:</strong>
                    {{ $course->id }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Course Name:</strong>
                    {{ $course->name }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Description:</strong>
                    {{ $course->description ?? 'No description available' }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Duration:</strong>
                    {{ $course->duration }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Fee:</strong>
                    {{ $course->fee }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Difficulty:</strong>
                    {{ $course->difficulty }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Status:</strong>

                    @if($course->is_active)
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                            Active
                        </span>
                    @else
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                            Inactive
                        </span>
                    @endif
                </p>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-8">

                <a
                    href="{{ url('/courses/' . $course->id . '/edit') }}"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg text-center hover:bg-blue-700"
                >
                    Edit Course
                </a>

                <a
                    href="{{ url('/courses') }}"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-center hover:bg-gray-300"
                >
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
