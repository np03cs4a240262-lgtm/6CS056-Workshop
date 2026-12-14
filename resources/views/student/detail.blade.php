<x-layouts.app title="Student Details">

    <div class="max-w-3xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow p-6 sm:p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                Student Details
            </h1>

            <div class="space-y-4">

                <p class="text-gray-700">
                    <strong class="text-gray-900">ID:</strong>
                    {{ $student->id }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Name:</strong>
                    {{ $student->name }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Email:</strong>
                    {{ $student->email }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Phone:</strong>
                    {{ $student->phone }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Address:</strong>
                    {{ $student->address }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Date of Birth:</strong>
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>

                <p class="text-gray-700">
                    <strong class="text-gray-900">Age:</strong>
                    {{ $student->age ?? 'Not available' }}
                </p>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-8">

                <a
                    href="{{ url('/students/' . $student->id . '/edit') }}"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg text-center hover:bg-blue-700"
                >
                    Edit Student
                </a>

                <a
                    href="{{ url('/students') }}"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-center hover:bg-gray-300"
                >
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
