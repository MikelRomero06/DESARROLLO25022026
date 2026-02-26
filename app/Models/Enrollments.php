<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Course;
use App\Models\Grade;
class Enrollments extends Model
{
    public function student() {
        return $this->belongsTo(Student::class);
    }

    public function course() {
        return $this->belongsTo(Course::class);
    }

    public function grades() {
        return $this->hasMany(Grade::class);
    }
    /** @use HasFactory<\Database\Factories\EnrollmentsFactory> */
    use HasFactory;
}
