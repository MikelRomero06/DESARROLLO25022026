<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
class AcademicPeriod extends Model
{
    public function courses() {
        return $this->hasMany(Course::class);
    }
    /** @use HasFactory<\Database\Factories\AcademicPeriodFactory> */
    use HasFactory;
}
