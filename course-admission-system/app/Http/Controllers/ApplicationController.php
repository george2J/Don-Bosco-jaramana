<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    private function resolveAllowedFileMimes(?array $allowedFileTypes): array
    {
        $allowedFileTypes = is_array($allowedFileTypes) && $allowedFileTypes !== []
            ? $allowedFileTypes
            : ['pdf', 'docx'];

        return collect($allowedFileTypes)
            ->flatMap(fn ($type) => match ($type) {
                'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
                'pdf' => ['pdf'],
                'docx' => ['docx'],
                default => [$type],
            })
            ->unique()
            ->values()
            ->all();
    }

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

        $fields = $course->registrationFields()
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $rules = [

            'full_name' => [
                'required',
                'string',
                'max:255'
            ],

            'phone' => [
                'required',
                'string',
                'digits:10',
                'starts_with:09'
            ],

            'age' => [
                'nullable',
                'numeric',
                'min:0',
                'max:60'
            ],

            'email' => [
                'nullable',
                'email'
            ],

            'city' => [
                'required',
                'string',
                'max:255'
            ],

            'education' => [
                'nullable',
                'string',
                'max:255'
            ],

            'experience' => [
                'nullable',
                'string'
            ],

            'reason' => [
                'required',
                'string'
            ],

            'availability' => [
                'nullable',
                'string'
            ],

            'notes' => [
                'nullable',
                'string'
            ],

            'dynamic' => [
                'nullable',
                'array'
            ],
        ];

        /*
         * DYNAMIC FIELDS VALIDATION
         */
        foreach ($fields as $field) {

            $key = "dynamic.{$field->id}";

            /*
             * FILE TYPES FROM OPTIONS
             */
            $allowedFileTypes = $this->resolveAllowedFileMimes(
                $field->options
            );

            $rules[$key] = match ($field->field_type->value) {

                'file' => $field->is_required
                    ? [
                        'required',
                        'file',
                        'mimes:' . implode(',', $allowedFileTypes),
                        'max:10240'
                    ]
                    : [
                        'nullable',
                        'file',
                        'mimes:' . implode(',', $allowedFileTypes),
                        'max:10240'
                    ],

                'number' => $field->is_required
                    ? ['required', 'numeric']
                    : ['nullable', 'numeric'],

                'email' => $field->is_required
                    ? ['required', 'email']
                    : ['nullable', 'email'],

                'select' => $field->is_required
                    ? ['required', 'string']
                    : ['nullable', 'string'],

                default => $field->is_required
                    ? ['required', 'string']
                    : ['nullable', 'string'],
            };

            /*
             * VALIDATE SELECT OPTIONS
             */
            if (
                $field->field_type->value === 'select'
                && is_array($field->options)
                && $field->options !== []
            ) {

                $rules[$key][] =
                    'in:' . implode(',', $field->options);
            }
        }

        $validated = $request->validate($rules);

        /*
         * CREATE APPLICATION
         */
        $application = CourseApplication::create([

            ...$validated,

            'course_id' => $course->id,

            'status' => 'new',
        ]);
        app(\App\Services\InterviewResultService::class)
             ->calculateInitialScore($application);

        /*
         * SAVE DYNAMIC ANSWERS
         */
        foreach ($fields as $field) {

            $value = $request->input(
                "dynamic.{$field->id}"
            );

            /*
             * HANDLE FILE UPLOAD
             */
            if (
                $field->field_type->value === 'file'
                && $request->hasFile("dynamic.{$field->id}")
            ) {

                $uploadedFile = $request->file(
                    "dynamic.{$field->id}"
                );

                $value = $uploadedFile->store(
                    "registration-fields/{$course->id}/{$application->id}",
                    'public'
                );
            }

            /*
             * SAVE ANSWER
             */
            if ($value !== null && $value !== '') {

                $application->fieldAnswers()->create([

                    'registration_field_id' => $field->id,

                    'answer' => $value,
                ]);
            }
            if (! $course->is_registration_open) {
             abort(403, 'Registration is closed.');
            }
        }

        return back()->with('success', true);
    }
}
