<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
USE Illuminate\Database\Eloquent\SoftDeletes;
class CourseApplication extends Model
{
    use SoftDeletes;
    protected $fillable = [
        "course_id",
        "full_name",
        "phone",
        "age",
        "email",
        "city",
        "education",
        "experience",
        "reason",
        "availability",
        "notes",
        "status"
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class,"application_id");
    }
    public function admissionDecision()
    {
        return $this->hasOne(AdmissionDecision::class,"application_id");
    }
}
