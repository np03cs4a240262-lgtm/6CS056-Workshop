```php
<x-layouts.app>
    <div class="container mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Create New Course</h1>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <!-- Course Name -->
            <div class="mb-4">
                <label for="name">Course Name</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    class="border p-2 w-full"
                    required
                >
                @error('name')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description">Description</label>
                <textarea
                    name="description"
                    id="description"
                    class="border p-2 w-full"
                    required
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Duration -->
            <div class="mb-4">
                <label for="duration">Duration</label>
                <input
                    type="text"
                    name="duration"
                    id="duration"
                    value="{{ old('duration') }}"
                    class="border p-2 w-full"
                    required
                >
                @error('duration')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Course Fee -->
            <div class="mb-4">
                <label for="fee">Course Fee</label>
                <input
                    type="number"
                    step="0.01"
                    name="fee"
                    id="fee"
                    value="{{ old('fee') }}"
                    class="border p-2 w-full"
                    required
                >
                @error('fee')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Difficulty -->
            <div class="mb-4">
                <label for="difficulty">Difficulty</label>
                <select
                    name="difficulty"
                    id="difficulty"
                    class="border p-2 w-full"
                    required
                >
                    <option value="">Select difficulty</option>
                    <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
                @error('difficulty')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-4">
                <label for="is_active">Status</label>
                <select
                    name="is_active"
                    id="is_active"
                    class="border p-2 w-full"
                    required
                >
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('is_active')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Save Course
            </button>

            <a
                href="{{ route('courses.index') }}"
                class="ml-3 text-gray-600"
            >
                Cancel
            </a>

        </form>
    </div>
</x-layouts.app>
```