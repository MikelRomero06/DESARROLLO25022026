<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enrollment;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'enrollment_date' => $this->faker->date(),
            'status' => $this->faker->randomElement(['inscrito', 'retirado', 'finalizado']),
            'final_average' => $this->faker->optional()->randomFloat(2, 60, 100),
            'student_id' => Student::inRandomOrder()->first()->id ?? Student::factory(),
            'course_id' => Course::inRandomOrder()->first()->id ?? Course::factory(),
        ];
    }
}
