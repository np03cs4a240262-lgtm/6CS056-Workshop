<x-layouts.app>
    <div class="container mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name">Course Name</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $course->name) }}"
                    class="border p-2 w-full"
                    required
                >
                @error('name')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description">Description</label>
                <textarea
                    name="description"
                    id="description"
                    class="border p-2 w-full"
                    required
                >{{ old('description', $course->description) }}</textarea>
                @error('description')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="duration">Duration</label>
                <input
                    type="text"
                    name="duration"
                    id="duration"
                    value="{{ old('duration', $course->duration) }}"
                    class="border p-2 w-full"
                    required
                >
                @error('duration')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="fee">Course Fee</label>
                <input
                    type="number"
                    step="0.01"
                    name="fee"
                    id="fee"
                    value="{{ old('fee', $course->fee) }}"
                    class="border p-2 w-full"
                    required
                >
                @error('fee')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="difficulty">Difficulty</label>
                <select
                    name="difficulty"
                    id="difficulty"
                    class="border p-2 w-full"
                    required
                >
                    <option value="Easy"
                        {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>
                        Easy
                    </option>

                    <option value="Medium"
                        {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="Hard"
                        {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>
                        Hard
                    </option>
                </select>
                @error('difficulty')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="is_active">Status</label>
                <select name="is_active" id="is_active"
                    class="border p-2 w-full">
                    <option value="1"
                        {{ old('is_active', $course->is_active) == 1 ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ old('is_active', $course->is_active) == 0 ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded">
                Update Course
            </button>

            <a href="{{ route('courses.index') }}"
                class="ml-3 text-gray-600">
                Cancel
            </a>

        </form>
    </div>
</x-layouts.app>
