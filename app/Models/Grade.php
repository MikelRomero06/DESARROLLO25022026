<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Enrollments;
class Grade extends Model
{
    public function enrollment() {
        return $this->belongsTo(Enrollment::class);
    }
    /** @use HasFactory<\Database\Factories\GradeFactory> */
    use HasFactory;
}
