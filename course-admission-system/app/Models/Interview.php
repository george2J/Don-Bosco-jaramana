<?php

namespace App\Models;

use App\Models\ActivityLog;
use App\Services\InterviewResultService;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Interview extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'application_id',
        'interviewer_id',
        'scheduled_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        /**
         * CREATED LOG
         */
        static::created(function ($interview) {

            ActivityLog::create([
                'user_id' => Auth::id() ?? null,

                'action' => 'interview_created',

                'target_type' => 'Interview',

                'target_id' => $interview->id,

                'old_values' => null,

                'new_values' => [
                    'application_id' => $interview->application_id,
                    'scheduled_at' => $interview->scheduled_at,
                    'status' => $interview->status,
                ],

                'description' =>
                    'Interview created for application #' .
                    $interview->application_id,
            ]);
        });

        /**
         * UPDATED LOG + FINALIZE
         */
        static::updated(function ($interview) {

            /**
             * ACTIVITY LOG
             */
            ActivityLog::create([
                'user_id' => Auth::id() ?? null,

                'action' => 'interview_updated',

                'target_type' => 'Interview',

                'target_id' => $interview->id,

                'old_values' => $interview->getOriginal(),

                'new_values' => $interview->getChanges(),

                'description' =>
                    'Interview updated for application #' .
                    $interview->application_id,
            ]);

            /**
             * FINALIZE ONLY WHEN STATUS BECOMES COMPLETED
             */
            if (
                ! $interview->wasChanged('status') ||
                $interview->status !== 'completed'
            ) {
                return;
            }

            app(InterviewResultService::class)
                ->finalize($interview);
        });
    }

    /**
     * RELATIONS
     */

    public function application()
    {
        return $this->belongsTo(
            CourseApplication::class,
            'application_id'
        );
    }

    public function interviewer()
    {
        return $this->belongsTo(
            User::class,
            'interviewer_id'
        );
    }

    public function answers()
    {
        return $this->hasMany(
            InterviewAnswer::class
        );
    }

    /**
     * LABEL FOR FILAMENT SELECTS
     */
    public function getInterviewLabelAttribute(): string
    {
        $student = $this->application?->full_name
            ?? 'Unknown Student';

        $course = $this->application?->course?->name
            ?? 'Unknown Course';

        $date = $this->scheduled_at
            ? $this->scheduled_at->format('Y-m-d H:i')
            : 'No Date';

        return "{$student} | {$course} | {$date}";
    }
}
