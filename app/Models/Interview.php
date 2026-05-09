<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    use SoftDeletes;
    protected $fillable = [
        "application_id",
        "interviewer_id",
        "date",
        "time",
        "status",
        "notes",
    ];

    public function application()
    {
        return $this->belongsTo(CourseApplication::class,"application_id");
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class,"interviewer_id");
    }

    public function answers()
    {
        return $this->hasMany(InterviewAnswer::class);
    }
    public function getInterviewLabelAttribute(): string
    {
    return $this->application->full_name . ' - ' . $this->date;
    }
}
