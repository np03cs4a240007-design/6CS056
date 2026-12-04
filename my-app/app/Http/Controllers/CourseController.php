<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display all courses
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $courses = Course::latest()->paginate(10);
        } else {
            $courses = $user->courses()->latest()->paginate(10);
        }

        return view('courses.index', compact('courses'));
    }

    // Search courses (Workshop 5)
    public function search(Request $request)
    {
        // Get the search term
        $search = $request->query('search', '');

        // Get the currently logged-in user
        $user = auth()->user();

        // Build the course query
        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $user->courses();
        }

        // Search courses by title
        $query->where('title', 'LIKE', '%' . $search . '%');

        // Return matching courses as JSON
        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    // Show create course form
    public function create()
    {
        return view('courses.create');
    }

    // Store new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:courses,code',
            'description' => 'nullable|string',
            'duration_weeks' => 'required|integer|min:1',
        ]);

        auth()->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Display a single course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    // Show edit course form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:courses,code,' . $course->id,
            'description' => 'nullable|string',
            'duration_weeks' => 'required|integer|min:1',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}