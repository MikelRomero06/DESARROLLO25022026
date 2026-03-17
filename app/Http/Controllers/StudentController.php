<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentController extends Controller
{
    /**
     * Muestra la lista de estudiantes.
     */
    public function index()
    {
        return Inertia::render('Students/Index', [
            // Filtramos por rol 'student' para no mezclar con profesores
            'students' => Student::where('role', 'student')->get()
        ]);

    }

    public function create() {
        return Inertia::render('Students/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
        ]);

        $data['role'] = 'student'; // Se asegura de que sea estudiante

        \App\Models\Student::create($data);

        return redirect()->route('student.index'); // Redirecciona a la lista
    }

    public function edit(Student $student)
    {
        return Inertia::render('Students/Edit', [
            'student' => $student
        ]);
    }

    /**
     * Actualiza un estudiante existente.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('message', 'Estudiante actualizado');
    }
}
