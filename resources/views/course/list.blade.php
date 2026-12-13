<x-layouts.app>
    <div class="container mx-auto p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Courses List</h1>

            <a href="{{ route('courses.create') }}"
               class="bg-blue-500 text-white px-4 py-2 rounded">
                Add New Course
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Course Name</th>
                    <th class="border p-2">Duration</th>
                    <th class="border p-2">Fee</th>
                    <th class="border p-2">Difficulty</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td class="border p-2">{{ $course->id }}</td>
                        <td class="border p-2">{{ $course->name }}</td>
                        <td class="border p-2">{{ $course->duration }}</td>
                        <td class="border p-2">{{ $course->fee }}</td>
                        <td class="border p-2">{{ $course->difficulty }}</td>
                        <td class="border p-2">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </td>
                        <td class="border p-2">
                            <a href="{{ route('courses.show', $course) }}"
                               class="text-blue-600">View</a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="text-green-600 ml-2">Edit</a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Delete this course?')"
                                    class="text-red-600 ml-2">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border p-4 text-center">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</x-layouts.app>
