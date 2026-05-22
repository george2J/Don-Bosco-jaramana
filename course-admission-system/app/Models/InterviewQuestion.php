<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewQuestion extends Model
{
    protected $fillable = [
        "course_id",
        "question",
        "type",
        "options",
        "has_score",
    ];
    protected $casts = [
        'options' => 'array',
        'has_score'=>'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function answers()
    {
        return $this->hasMany(InterviewAnswer::class, 'question_id');
    }
}
