<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display the list of courses and the creation form.
     */
    public function index(): View
    {
        $courses = Course::with(['faculty', 'teacher'])
            ->orderBy('name')
            ->paginate(15);

        $faculties = Faculty::orderBy('name')->get();
        $teachers = User::where('role', 'teacher')
            ->orderBy('name')
            ->get();

        return view('courses.index', compact('courses', 'faculties', 'teachers'));
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'name' => ['required', 'string', 'max:255'],
            'faculty_id' => ['nullable', 'exists:faculties,id'],
            'teacher_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
            'units' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course added successfully.');
    }

    /**
     * Delete a course record.
     */
    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
