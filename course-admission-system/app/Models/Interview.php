<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Interview extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "application_id",
        "interviewer_id",
        "scheduled_at",
        "status",
        "notes",
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(CourseApplication::class, "application_id");
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, "interviewer_id");
    }

    public function answers()
    {
        return $this->hasMany(InterviewAnswer::class);
    }

    public function getInterviewLabelAttribute(): string
    {
        return ($this->application?->full_name ?? 'Unknown')
            . ' - '
            . ($this->scheduled_at?->format('Y-m-d H:i') ?? 'Not scheduled');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}
