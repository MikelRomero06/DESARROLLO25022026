<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\AcademicPeriod;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        // Cargamos las relaciones para evitar el error de "RelationNotFound"
        // 'teacher' y 'academicPeriod' deben coincidir con los métodos en tu modelo Course
        $courses = Course::with(['teacher', 'academicPeriod'])->get();

        return Inertia::render('Courses/Index', [
            'courses' => $courses
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Courses/Create', [
            // Filtramos estudiantes con rol de profesor
            'teachers' => Student::where('role', 'teacher')->get(),
            'periods' => AcademicPeriod::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:courses,code',
            'description' => 'nullable|string',
            'credits' => 'required|integer',
            'capacity' => 'required|integer',
            'teacher_id' => 'required|exists:students,id',
            'academic_period_id' => 'required|exists:academic_periods,id',
            'status' => 'required|string',
        ]);

        Course::create($validated);

        return redirect()->route('courses.index');
    }
}
