<?php

namespace Database\Factories;

use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Place>
 */
class PlaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campus_id' => Campus::factory(),
            'name' => fake()->words(2, true),
            'address' => fake()->streetAddress(),
            'category' => fake()->randomElement(['Cafet', 'Lab', 'Perpustakaan', 'Grha Samapta']),
        ];
    }
}