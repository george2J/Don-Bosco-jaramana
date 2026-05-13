<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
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

    public function canTransitionTo(ApplicationStatus $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    public function isFinalState(): bool
    {
        return in_array($this->status, [
            ApplicationStatus::ACCEPTED,
            ApplicationStatus::REJECTED,
            ApplicationStatus::CANCELLED,
        ], true);
    }

    public function getStatusLabelAttribute(): string
    {
        return str($this->status->value)
            ->replace('_', ' ')
            ->title();
    }
}
