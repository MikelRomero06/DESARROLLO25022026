<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Esto creará 50 estudiantes usando la lógica del Factory
        Student::factory()->count(50)->create();
    }
}
