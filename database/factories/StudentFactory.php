<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'role' => 'student', // Por defecto todos son estudiantes
            // Si tienes faculty_id, puedes ponerlo aquí
            // 'faculty_id' => \App\Models\Faculty::all()->random()->id,
        ];
    }

    // Este es un "estado" para crear profesores fácilmente
    public function teacher(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'teacher',
        ]);
    }
}
