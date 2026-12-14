<x-layouts.app title="Edit Student">

    <div class="max-w-3xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow p-6 sm:p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Edit Student
            </h1>

            <p class="text-gray-500 mb-6">
                Update the student details below.
            </p>

            <form action="{{ url('/students/' . $student->id) }}" method="POST">
                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <div class="flex flex-col sm:flex-row gap-3 mt-6">

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
                    >
                        Update Student
                    </button>

                    <a
                        href="{{ url('/students/' . $student->id) }}"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-center hover:bg-gray-300"
                    >
                        Cancel
                    </a>

                </div>
            </form>

        </div>

    </div>

</x-layouts.app>
