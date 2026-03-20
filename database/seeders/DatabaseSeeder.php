<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Teacher;
use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Grade;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Faculty::factory(20)->create();

        \App\Models\AcademicPeriod::factory()->create(['name' => '2026-1' ]);
        \App\Models\Teacher::factory(10)->create();
        $this->call(StudentSeeder::class);
        \App\Models\Course::factory(10)->create();
        $this->call(EnrrollmentSeeder::class);
        \App\Models\Grade::factory(100)->create();
    }
}
