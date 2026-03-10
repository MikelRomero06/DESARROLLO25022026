<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = [
        'name', 'code', 'description', 'credits',
        'capacity', 'status', 'teacher_id', 'academic_period_id'
    ];

    // ESTO ES LO QUE TE FALTA
    // El nombre de esta función debe ser EXACTAMENTE "teacher"
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'teacher_id');
    }

    // ESTO ES LO QUE TE FALTA
    // El nombre de esta función debe ser EXACTAMENTE "academicPeriod"
    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }
}
