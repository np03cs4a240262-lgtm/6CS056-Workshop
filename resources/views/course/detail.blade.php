<x-layouts.app>
    <div class="container mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Course Details</h1>

        <div class="border rounded p-6">

            <p class="mb-3">
                <strong>Course ID:</strong>
                {{ $course->id }}
            </p>

            <p class="mb-3">
                <strong>Course Name:</strong>
                {{ $course->name }}
            </p>

            <p class="mb-3">
                <strong>Description:</strong>
                {{ $course->description ?? 'No description available' }}
            </p>

            <p class="mb-3">
                <strong>Duration:</strong>
                {{ $course->duration }}
            </p>

            <p class="mb-3">
                <strong>Fee:</strong>
                {{ $course->fee }}
            </p>

            <p class="mb-3">
                <strong>Difficulty:</strong>
                {{ $course->difficulty }}
            </p>

            <p class="mb-3">
                <strong>Status:</strong>
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </p>

        </div>

        <div class="mt-6">
            <a href="{{ route('courses.edit', $course) }}"
               class="bg-green-500 text-white px-4 py-2 rounded">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                Back to Courses
            </a>
        </div>

    </div>
</x-layouts.app>
