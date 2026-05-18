<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationFieldAnswer extends Model
{
    protected $fillable = [
        'application_id',
        'registration_field_id',
        'answer',
    ];

    public function application()
    {
        return $this->belongsTo(CourseApplication::class, 'application_id');
    }

    public function registrationField()
    {
        return $this->belongsTo(CourseRegistrationField::class, 'registration_field_id');
    }
}
