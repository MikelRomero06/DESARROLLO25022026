<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicPeriodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->year() . '-' . $this->faker->randomElement(['I', 'II']),

            'start_date' => $this->faker->date(),
            'end_date' => $this->faker->dateTimeBetween('now', '+6 months')->format('Y-m-d'),
        ];
    }
}
