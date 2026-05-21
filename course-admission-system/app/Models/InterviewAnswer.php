<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewAnswer extends Model
{
    protected $fillable = [
        "interview_id",
        "question_id",
        "answer",
        "score",
    ];

    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    public function question()
    {
        return $this->belongsTo(InterviewQuestion::class, "question_id");
    }
    protected static function booted(): void
  {
    static::saved(function ($answer) {

        $interview = $answer->interview;

        if (! $interview) {
            return;
        }

        // عدد الأسئلة المطلوبة
        $totalQuestions = $interview->application
        ->course
        ->interviewQuestions()
        ->count();

        // عدد الإجابات الحالية
        $answered = $interview->answers()->count();

        // إذا جاوب على كل الأسئلة
        if ($totalQuestions > 0 && $totalQuestions === $answered) {

            // حدّث حالة المقابلة
            $interview->update([
                'status' => 'completed',
            ]);

            // نادِ finalize
            app(\App\Services\InterviewResultService::class)
                ->finalize($interview);
        }
    });
}
}
