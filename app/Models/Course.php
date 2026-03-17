<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Put it here
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory; // And here

    protected $fillable = [
        'name', 'code', 'description', 'credits',
        'capacity', 'teacher_id', 'academic_period_id', 'status'
    ];

    // Make sure these relationship names match your Controller's "with" call
    public function teacher()
    {
        return $this->belongsTo(Student::class, 'teacher_id');
    }

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class);
    }
}
