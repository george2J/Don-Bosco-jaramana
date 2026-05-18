<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\RegistrationFieldType;
class CourseRegistrationField extends Model
{
    protected $fillable = [
        'course_id',
        'label',
        'field_name',
        'field_type',
        'is_required',
        'options',
        'placeholder',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'options' => 'array',
        'field_type' => RegistrationFieldType::class,
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function answers()
    {
        return $this->hasMany(ApplicationFieldAnswer::class, 'registration_field_id');
    }
}
