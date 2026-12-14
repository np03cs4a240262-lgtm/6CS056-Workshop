<x-layouts.app title="Students">

    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Students</h1>
                <p class="text-gray-500 mt-1">Manage your students here.</p>
            </div>

            <a href="{{ url('/students/create') }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                + Create Student
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full min-w-[600px] text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-4">{{ $student->id }}</td>
                            <td class="p-4 font-medium">{{ $student->name }}</td>
                            <td class="p-4">{{ $student->email }}</td>
                            <td class="p-4">{{ $student->phone }}</td>

                            <td class="p-4 whitespace-nowrap">
                                <a href="{{ url('/students/' . $student->id) }}"
                                   class="text-blue-600 hover:underline">
                                    View
                                </a>

                                <a href="{{ url('/students/' . $student->id . '/edit') }}"
                                   class="text-green-600 hover:underline ml-2">
                                    Edit
                                </a>

                                <x-delete-form :action="url('/students/' . $student->id)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-layouts.app>