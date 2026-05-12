<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseApplication;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create(Course $course)
    {
        abort_if($course->status !== 'open', 404);

        return view('courses.apply', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        abort_if($course->status !== 'open', 404);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'age' => ['nullable', 'numeric'],
            'email' => ['nullable', 'email'],
            'city' => ['required', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'experience' => ['nullable', 'string'],
            'reason' => ['required', 'string'],
            'availability' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        CourseApplication::create([
            ...$validated,
            'course_id' => $course->id,
            'status' => 'new',
        ]);

        return back()->with('success', true);
    }
}
