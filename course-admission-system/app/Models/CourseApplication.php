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
        'score',
    ];

    protected $casts = [
        'status' => ApplicationStatus::class,
    ];

    /*
     * APPENDS
     */
    protected $appends = [
        'whatsapp_number',
        'interview_message',
    ];

    protected static function booted(): void
    {
        static::updated(function ($application) {

            if (! $application->wasChanged('status')) {
                return;
            }

            ActivityLog::create([
                'user_id' => Auth::id(),

                'action' => 'status_changed',

                'target_type' => self::class,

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

    /*
     * RELATIONS
     */

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function interviews()
    {
        return $this->hasMany(
            Interview::class,
            'application_id'
        );
    }

    public function admissionDecision()
    {
        return $this->hasOne(
            AdmissionDecision::class,
            'application_id'
        );
    }

    public function fieldAnswers()
    {
        return $this->hasMany(
            ApplicationFieldAnswer::class,
            'application_id'
        );
    }

    /*
     * WHATSAPP NUMBER
     */

    public function getWhatsappNumberAttribute(): ?string
    {
        $phone = preg_replace(
            '/\D+/',
            '',
            (string) $this->phone
        );

        if (str_starts_with($phone, '00')) {
            $phone = substr($phone, 2);
        }

        if (str_starts_with($phone, '09')) {

            $phone = '963' . substr($phone, 1);

        } elseif (
            str_starts_with($phone, '9')
            && strlen($phone) === 9
        ) {

            $phone = '963' . $phone;
        }

        $phone = preg_replace('/\D+/', '', $phone);

        return empty($phone)
            ? null
            : $phone;
    }

    /*
     * INTERVIEW MESSAGE
     */

    public function getInterviewMessageAttribute(): string
    {
        $interview = $this->interviews
            ->whereNotNull('scheduled_at')
            ->sortBy('scheduled_at')
            ->first();

        $interviewDate = $interview?->scheduled_at
            ? $interview->scheduled_at->format('Y-m-d H:i')
            : 'سيتم تحديد الموعد قريباً';

        $courseName = $this->course?->name ?? '';

        return
            "مرحباً {$this->full_name}، لقد تم اختيارك لاجراء المقابلة في كورس {$courseName}\n"
            . "موعد المقابلة: {$interviewDate}";
    }

    /*
     * STATUS TRANSITIONS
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
                ApplicationStatus::CANCELLED,
            ],
            ApplicationStatus::ELIGIBLE_FOR_INTERVIEW => [
                ApplicationStatus::CONTACTED,
                ApplicationStatus::CANCELLED,
            ],

            ApplicationStatus::CONTACTED => [
                ApplicationStatus::CANCELLED,
            ],

            ApplicationStatus::INTERVIEW_SCHEDULED => [
                ApplicationStatus::CANCELLED,
            ],

            ApplicationStatus::INTERVIEW_COMPLETED => [
                ApplicationStatus::ACCEPTED,
                ApplicationStatus::REJECTED,
                ApplicationStatus::WAITING_LIST,
            ],

            default => [],
        };
    }

    public function canTransitionTo(
        ApplicationStatus $status
    ): bool {

        return in_array(
            $status,
            $this->allowedTransitions(),
            true
        );
    }

    public function isFinalState(): bool
    {
        return $this->admissionDecision !== null
            && in_array($this->status, [
                ApplicationStatus::ACCEPTED,
                ApplicationStatus::REJECTED,
                ApplicationStatus::CANCELLED,
            ], true);
    }
    public function latestInterview()
   {
    return $this->hasOne(Interview::class,'application_id')
        ->latestOfMany();
   }
}
