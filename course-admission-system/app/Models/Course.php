<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        "name",
        "description",
        "start_date",
        "capacity",
        "status"
    ];

    public function applications()
    {
        return $this->hasMany(CourseApplication::class);
    }

    public function interviewQuestions()
    {
        return $this->hasMany(InterviewQuestion::class);
    }

}
