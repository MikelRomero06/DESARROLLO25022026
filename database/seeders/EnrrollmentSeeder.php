<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Database\Seeder;
use App\Models\Enrollment;

class EnrrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $courses = Course::all();

        for ($i = 0; $i < 30; $i++) {
            try {
                Enrollment::factory()->create([
                    'student_id' => $students->random()->id,
                    'course_id' => $courses->random()->id,
                ]);
            } catch (\Exception $e) {
                continue;
            }
        }
    }
}
