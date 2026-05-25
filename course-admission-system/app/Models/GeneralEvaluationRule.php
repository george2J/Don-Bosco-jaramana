<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneralEvaluationRule extends Model
{
    protected $fillable = [

        'course_id',

        'field_name',

        'condition_type',

        'condition_value',

        'points',

        'is_active',
    ];

    protected $casts = [

        'is_active' => 'boolean',

        'points' => 'integer',
    ];

    /*
     * RELATIONS
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
