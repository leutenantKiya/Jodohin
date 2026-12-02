<?php

namespace Database\Factories;

use App\Models\Campus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campus>
 */
class CampusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Universitas ' . fake()->unique()->lastName(),
            'city' => fake()->randomElement(['Yogyakarta', 'Sleman', 'Bantul']),
            'lat' => fake()->latitude(-7.85, -7.70),
            'lng' => fake()->longitude(110.30, 110.45),
        ];
    }
}
