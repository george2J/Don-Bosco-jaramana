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
        "slug"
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
       if (!$course->slug) {
           $course->slug = Str::slug($course->name);
         }
      });
    }

    public function registrationFields()
    {
        return $this->hasMany(CourseRegistrationField::class);
    }
}
