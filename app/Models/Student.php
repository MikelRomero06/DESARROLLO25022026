<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
class Student extends Model
{
    protected $fillable = ['nombre', 'apellido', 'telefono', 'correo'];
    public function courses() {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;
}
