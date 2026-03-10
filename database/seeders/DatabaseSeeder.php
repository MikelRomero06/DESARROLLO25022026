<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\FacultyFactory;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Creamos 20 Estudiantes normales
        \App\Models\Student::factory(20)->create();

        // 2. Creamos 10 Profesores usando el estado que definimos arriba
        \App\Models\Student::factory(10)->teacher()->create();
    }
}
