<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FacultyFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Elige solo entre tus 3 opciones
            'name' => $this->faker->randomElement(['ICC', 'INDUSTRIAL', 'CIVIL']),

            // Generamos un código único para que la DB no proteste
            // Ej: ICC-42, IND-15...
            'code' => $this->faker->unique()->bothify('??-####'),

            'description' => $this->faker->sentence(),
        ];
    }
}
