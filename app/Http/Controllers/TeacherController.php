<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TeacherController extends Controller
{
    // Mostrar lista de profesores (filtrados por rol)
    public function index()
    {
        $teachers = \App\Models\Teacher::all();

        return Inertia::render('Teachers/Index', [
            'teachers' => $teachers
        ]);
    }

    // Formulario de creación
    public function create()
    {
        return Inertia::render('Teachers/Create');
    }

    // Guardar nuevo profesor
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
        ]);

        // Asignamos el rol 'teacher' automáticamente
        $data['role'] = 'teacher';

        Student::create($data);

        return redirect()->route('teachers.index')->with('success', 'Profesor creado correctamente');
    }

    // Edición de profesor
    public function edit($id)
    {
        $teacher = Student::where('role', 'teacher')->findOrFail($id);
        return Inertia::render('Teachers/Edit', ['teacher' => $teacher]);
    }

    // Actualizar datos
    public function update(Request $request, $id)
    {
        $teacher = Student::where('role', 'teacher')->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $teacher->id,
        ]);

        $teacher->update($data);

        return redirect()->route('teachers.index');
    }

    // Eliminar profesor (SoftDelete)
    public function destroy($id)
    {
        $teacher = Student::where('role', 'teacher')->findOrFail($id);
        $teacher->delete();

        return redirect()->route('teachers.index');
    }
}
