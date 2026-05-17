<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdmissionDecision extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'application_id',
        'decision',
        'reason',
        'notes',
        'decided_at',
    ];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        $syncApplication = function (self $decision): void {

            if (! $decision->application) {
                return;
            }

            $newStatus = ApplicationStatus::from($decision->decision);

            if ($decision->application->status === $newStatus) {
                return;
            }

            // 🚀 FORCE FINAL SYNC (no workflow block for final decision)
            $decision->application->update([
                'status' => $newStatus,
            ]);
        };

        static::created(function (self $decision) use ($syncApplication) {

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'decision_created',
                'target_type' => 'AdmissionDecision',
                'target_id' => $decision->id,
                'old_values' => [
                    'status_before' => $decision->application?->status?->value,
                ],
                'new_values' => [
                    'decision' => $decision->decision,
                ],
                'description' => 'Final decision set to ' . $decision->decision,
            ]);

            $syncApplication($decision);
        });

        static::updated(function (self $decision) use ($syncApplication) {

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'decision_updated',
                'target_type' => 'AdmissionDecision',
                'target_id' => $decision->id,
                'old_values' => [
                    'decision' => $decision->getOriginal('decision'),
                ],
                'new_values' => [
                    'decision' => $decision->decision,
                ],
                'description' =>
                    'Decision changed from ' .
                    $decision->getOriginal('decision') .
                    ' to ' .
                    $decision->decision,
            ]);

            $syncApplication($decision);
        });
    }

    public function application()
    {
        return $this->belongsTo(CourseApplication::class, 'application_id');
    }
}
