<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display all courses
    public function index()
    {
        $courses = Course::all();

        return view('courses.index', compact('courses'));
    }

    // Show create form
    public function create()
    {
        return view('courses.create');
    }

    // Save new course
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'duration' => 'required',
            'fee' => 'required|numeric',
            'difficulty' => 'required',
            'is_active' => 'required|boolean',
        ]);

        Course::create($request->all());

        return redirect('/courses')->with('success', 'Course added successfully!');
    }

    // Display one course
    public function show($id)
    {
        $course = Course::findOrFail($id);

        return view('courses.show', compact('course'));
    }

    // Show edit form
    public function edit($id)
    {
        $course = Course::findOrFail($id);

        return view('courses.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'duration' => 'required',
            'fee' => 'required|numeric',
            'difficulty' => 'required',
            'is_active' => 'required|boolean',
        ]);

        $course->update($request->all());

        return redirect('/courses')->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        $course->delete();

        return redirect('/courses')->with('success', 'Course deleted successfully!');
    }
}
