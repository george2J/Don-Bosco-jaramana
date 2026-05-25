<?php

namespace App\Models;
use App\Models\CourseRegistrationField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Course extends Model
{
    protected $fillable = [
        "name",
        "description",
        "start_date",
        "capacity",
        "status",
        "slug",
        "is_registration_open",
    ];

    public function applications()
    {
        return $this->hasMany(CourseApplication::class);
    }

    public function interviewQuestions()
    {
        return $this->hasMany(InterviewQuestion::class, 'course_id');
    }
protected static function boot()
{
    parent::boot();

    static::creating(function ($course) {
        if (! $course->slug) {
            $baseSlug = Str::slug($course->name);
            $slug = $baseSlug;
            $counter = 2;

            while (static::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $course->slug = $slug;
        }
    });
}

    public function registrationFields()
    {
        return $this->hasMany(CourseRegistrationField::class);
    }
    public function evaluationRules()
    {
        return $this->hasMany(GeneralEvaluationRule::class);
    }
    protected $casts = [
        'start_date' => 'datetime',
        'is_registration_open' => 'boolean',
    ];
}
