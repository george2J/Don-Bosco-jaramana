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

        $fields = $course->registrationFields()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('courses.apply', compact('course', 'fields'));
    }

    public function store(Request $request, Course $course)
    {
        abort_if($course->status !== 'open', 404);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-]+$/','starts_with:09'],
            'age' => ['nullable', 'numeric','min:0','max:60'],
            'email' => ['nullable', 'email'],
            'city' => ['required', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'experience' => ['nullable', 'string'],
            'reason' => ['required', 'string'],
            'availability' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $application = CourseApplication::create([
            ...$validated,
            'course_id' => $course->id,
            'status' => 'new',
        ]);

        if ($request->has('dynamic')) {
            foreach ($request->input('dynamic') as $fieldId => $value) {
                $application->fieldAnswers()->create([
                    'registration_field_id' => $fieldId,
                    'answer' => $value,
                ]);
            }
        }

        return back()->with('success', true);
    }
}
