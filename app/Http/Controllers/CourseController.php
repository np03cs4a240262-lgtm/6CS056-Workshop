<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses
    public function index()
    {
        $courses = auth()->user()->role === 'admin'
            ? Course::all()
            : auth()->user()->courses;

        return view('course.list', [
            'courses' => $courses
        ]);
    }

    // Display create form
    public function create()
    {
        return view('course.create');
    }

    // Save a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    // Display one course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course
        ]);
    }

    // Display edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course
        ]);
    }

    // Update a course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete a course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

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