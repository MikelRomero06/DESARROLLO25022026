<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Teacher;
use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Teacher::factory()->count(10)->create();
        AcademicPeriod::factory()->create(['name' => '2026-I']);

        Student::factory(20)->create();

        Course::factory()->count(10)->create();
        $this->call(EnrrollmentSeeder::class);
    }
}
