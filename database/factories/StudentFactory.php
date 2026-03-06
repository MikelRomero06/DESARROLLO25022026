<?php

namespace Database\Factories;

use App\Models\Faculty; // Asegúrate de tener el modelo Faculty
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_code' => $this->faker->unique()->bothify('STU-#####'),
            'name'         => $this->faker->name(),
            'email'        => $this->faker->unique()->safeEmail(),
            'semester'     => $this->faker->numberBetween(1, 10),
            'status'       => $this->faker->randomElement(['active', 'inactive']),

            // Crea un Faculty automáticamente para cada estudiante o usa uno existente
            'faculty_id'   => Faculty::factory(),

            'created_at'   => now(),
            'updated_at'   => now(),
        ];
    }
}
