<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Inertia\Inertia;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        // Traemos la nota con toda su genealogía
        $grades = Grade::with([
            'enrollment.student',
            'enrollment.course'
        ])->latest()->get();

        return Inertia::render('Grades/Index', [
            'grades' => $grades
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100',
            'weight' => 'required|numeric|min:1|max:100',
            'evaluation_date' => 'required|date',
            'enrollment_id' => 'required|exists:enrollments,id',
        ]);

        Grade::create($validated);

        return redirect()->back()->with('message', 'Calificación registrada con éxito');
    }
}
