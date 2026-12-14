<x-layouts.app title="Edit Course">

    <div class="max-w-3xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow p-6 sm:p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Edit Course
            </h1>

            <p class="text-gray-500 mb-6">
                Update the course information below.
            </p>

            <form action="{{ url('/courses/' . $course->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Course Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $course->name) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >{{ old('description', $course->description) }}</textarea>

                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">
                        Duration
                    </label>

                    <input
                        type="text"
                        name="duration"
                        id="duration"
                        value="{{ old('duration', $course->duration) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                    @error('duration')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="fee" class="block text-sm font-medium text-gray-700 mb-2">
                        Course Fee
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="fee"
                        id="fee"
                        value="{{ old('fee', $course->fee) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                    @error('fee')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-2">
                        Difficulty
                    </label>

                    <select
                        name="difficulty"
                        id="difficulty"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                        <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>

                        <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>

                        <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
                    </select>

                    @error('difficulty')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">
                        Status
                    </label>

                    <select
                        name="is_active"
                        id="is_active"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="1" {{ old('is_active', $course->is_active) == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ old('is_active', $course->is_active) == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
                    >
                        Update Course
                    </button>

                    <a
                        href="{{ url('/courses') }}"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-center hover:bg-gray-300"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
