<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Teacher;
use App\Models\AcademicPeriod;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['ICC', 'INDUSTRIAL', 'CIVIL']),
            'code' => $this->faker->unique()->bothify('??-###'),
            'description' => $this->faker->paragraph(),
            'credits' => $this->faker->numberBetween(1, 5),
            'capacity' => $this->faker->numberBetween(20, 50),
            'status' => $this->faker->randomElement(['active', 'inactive']),

            'teacher_id' => \App\Models\Teacher::inRandomOrder()->first()->id,

            'academic_period_id' => \App\Models\AcademicPeriod::inRandomOrder()->first()->id,
        ];
    }
}
