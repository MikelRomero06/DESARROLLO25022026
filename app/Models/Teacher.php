<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
class Teacher extends Model
{
    protected $fillable = ['nombre', 'apellido', 'telefono', 'especialidad'];

    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    public function courses() {
        return $this->hasMany(Course::class);
    }

    use HasFactory;
}
