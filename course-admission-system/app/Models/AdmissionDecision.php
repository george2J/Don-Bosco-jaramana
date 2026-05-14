<?php

namespace App\Models;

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

    public function application()
    {
        return $this->belongsTo(CourseApplication::class, 'application_id');
    }

    protected static function booted(): void
    {
        static::created(function ($decision) {

            if ($decision->application && $decision->application->status !== $decision->decision) {

                $decision->application->update([
                    'status' => $decision->decision,
                ]);
            }
        });
    }
}
