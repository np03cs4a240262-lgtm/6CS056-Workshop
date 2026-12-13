
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    <a href="/courses">Back to Course List</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Course Name:</label>
        <input type="text" name="name" value="{{ $course->name }}">
        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ $course->description }}</textarea>
        <br><br>

        <label>Duration:</label>
        <input type="text" name="duration" value="{{ $course->duration }}">
        <br><br>

        <label>Fee:</label>
        <input type="number" step="0.01" name="fee" value="{{ $course->fee }}">
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty">
            <option value="Easy" {{ $course->difficulty == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ $course->difficulty == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ $course->difficulty == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        <br><br>

        <label>Status:</label>
        <select name="is_active">
            <option value="1" {{ $course->is_active ? 'selected' : '' }}>Active</option>
            <option value="0" {{ !$course->is_active ? 'selected' : '' }}>Inactive</option>
        </select>
        <br><br>

        <button type="submit">Update Course</button>
    </form>

</body>
</html>
