<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'full_name',
        'phone',
        'age',
        'email',
        'city',
        'education',
        'experience',
        'reason',
        'availability',
        'notes',
        'status',
    ];

    protected $casts = [
        'status' => ApplicationStatus::class,
    ];

    protected static function booted(): void
    {
        static::updated(function ($application) {

            if (! $application->isDirty('status')) {
                return;
            }

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'status_changed',
                'target_type' => 'CourseApplication',
                'target_id' => $application->id,

                'old_values' => [
                    'status' => $application->getOriginal('status')?->value,
                ],

                'new_values' => [
                    'status' => $application->status?->value,
                ],

                'description' =>
                    ($application->getOriginal('status')?->value ?? 'null')
                    . ' → '
                    . ($application->status?->value ?? 'null'),
            ]);
        });
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class, 'application_id');
    }

    public function admissionDecision()
    {
        return $this->hasOne(AdmissionDecision::class, 'application_id');
    }

    /**
     * AVAILABLE STATUS TRANSITIONS
     */
    public function allowedTransitions(): array
    {
        return match ($this->status) {

            ApplicationStatus::NEW => [
                ApplicationStatus::UNDER_REVIEW,
                ApplicationStatus::CANCELLED,
            ],

            ApplicationStatus::UNDER_REVIEW => [
                ApplicationStatus::ELIGIBLE_FOR_INTERVIEW,
                ApplicationStatus::REJECTED,
            ],

            ApplicationStatus::ELIGIBLE_FOR_INTERVIEW => [
                ApplicationStatus::CONTACTED,
                ApplicationStatus::REJECTED,
            ],

            ApplicationStatus::CONTACTED => [
                ApplicationStatus::INTERVIEW_SCHEDULED,
                ApplicationStatus::CANCELLED,
            ],

            ApplicationStatus::INTERVIEW_SCHEDULED => [
                ApplicationStatus::INTERVIEW_COMPLETED,
                ApplicationStatus::CANCELLED,
            ],

            ApplicationStatus::INTERVIEW_COMPLETED => [
                ApplicationStatus::ACCEPTED,
                ApplicationStatus::REJECTED,
                ApplicationStatus::WAITING_LIST,
            ],

            ApplicationStatus::WAITING_LIST => [
                ApplicationStatus::ACCEPTED,
                ApplicationStatus::REJECTED,
            ],

            default => [],
        };
    }

    /**
     * CHECK IF STATUS CHANGE IS ALLOWED
     */
    public function canTransitionTo(ApplicationStatus $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    /**
     * FINAL STATE CHECK (for UI locking)
     */
    public function isFinalState(): bool
    {
        return $this->admissionDecision !== null
            && in_array($this->status, [
                ApplicationStatus::ACCEPTED,
                ApplicationStatus::REJECTED,
                ApplicationStatus::CANCELLED,
            ], true);
    }

    public function fieldAnswers()
    {
    return $this->hasMany(ApplicationFieldAnswer::class, 'application_id');
    }
}

