<x-layouts.app title="Courses">

    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Courses
                </h1>

                <p class="text-gray-500 mt-1">
                    Manage your courses here.
                </p>
            </div>

            <a href="{{ url('/courses/create') }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                + Add New Course
            </a>

        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">

            <table class="w-full min-w-[800px] text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Course Name</th>
                        <th class="p-4">Duration</th>
                        <th class="p-4">Fee</th>
                        <th class="p-4">Difficulty</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr class="border-t hover:bg-gray-50">

                            <td class="p-4">{{ $course->id }}</td>

                            <td class="p-4 font-medium">
                                {{ $course->name }}
                            </td>

                            <td class="p-4">{{ $course->duration }}</td>

                            <td class="p-4">{{ $course->fee }}</td>

                            <td class="p-4">{{ $course->difficulty }}</td>

                            <td class="p-4">
                                @if($course->is_active)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                        Active
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 whitespace-nowrap">

                                <a href="{{ url('/courses/' . $course->id) }}"
                                   class="text-blue-600 hover:underline">
                                    View
                                </a>

                                <a href="{{ url('/courses/' . $course->id . '/edit') }}"
                                   class="text-green-600 hover:underline ml-2">
                                    Edit
                                </a>

                                <form action="{{ url('/courses/' . $course->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Delete this course?')"
                                        class="text-red-600 hover:underline ml-2">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>
