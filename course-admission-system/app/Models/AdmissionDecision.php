<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class AdmissionDecision extends Model
{
    use softDeletes;
    protected $fillable = [
        'application_id',
        'decision',
        'reason',
        'notes',
        'decided_at',
    ];

    public function application()
    {
        return $this->belongsTo(CourseApplication::class,"application_id");
    }
}
