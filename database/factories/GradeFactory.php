<?php

namespace Database\Factories;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->randomElement(['I Parcial', 'II Parcial', 'Tarea 1', 'Proyecto Final']),
            'description' => $this->faker->sentence(),
            'score' => $this->faker->randomFloat(2, 0, 100),
            'weight' => $this->faker->randomElement([10, 20, 30, 40]),
            'evaluation_date' => $this->faker->dateTimeBetween('-2 months', 'now'),
            // Buscamos una inscripción que ya exista o creamos una
            'enrollment_id' => Enrollment::inRandomOrder()->first()?->id ?? Enrollment::factory(),
        ];
    }
}
