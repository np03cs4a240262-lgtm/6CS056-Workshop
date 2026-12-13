<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display all courses
    public function index()
    {
        return view('course.list', [
            'courses' => Course::all()
        ]);
    }

    // Display the create course form
    public function create()
    {
        return view('course.create');
    }

    // Save a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    // Display one course
    public function show(Course $course)
    {
        return view('course.detail', [
            'course' => $course
        ]);
    }

    // Display the edit course form
    public function edit(Course $course)
    {
        return view('course.edit', [
            'course' => $course
        ]);
    }

    // Update an existing course
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete a course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    // Validation rules
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'duration' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard'])
            ],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
