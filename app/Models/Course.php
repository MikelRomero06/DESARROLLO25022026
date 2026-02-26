<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AcademicPeriod;
use App\Models\Teacher;
use App\Models\Student;
class Course extends Model
{
    protected $fillable = ['nombre'];


    public function teacher() {
        return $this->belongsTo(Teacher::class);
    }

    public function academicPeriod() {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function students() {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;
}
