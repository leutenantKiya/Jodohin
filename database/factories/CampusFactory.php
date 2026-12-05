<?php

namespace Database\Factories;

use App\Models\Campus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
            'name' => Str::limit('Universitas ' . fake()->unique()->lastName(), 150, ''),
            'city' => fake()->randomElement(['Yogyakarta', 'Sleman', 'Bantul', 'Bandung', 'Semarang', 'Surabaya']),
            'lat' => fake()->latitude(-8.20, -6.10),
            'lng' => fake()->longitude(106.50, 113.00),
        ];
    }
}
