<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Inertia\Inertia;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        return Inertia::render('Faculties/Index', [
            'faculties' => Faculty::withCount('teachers')->get() // Incluye cuántos profes hay por facultad
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:faculties|max:255',
            'code' => 'required|unique:faculties|max:10',
            'description' => 'nullable'
        ]);

        Faculty::create($validated);
        return redirect()->back();
    }
}
