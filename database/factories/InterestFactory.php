<?php

namespace Database\Factories;

use App\Models\Interest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Interest>
 */
class InterestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'name' => fake()->unique()->randomElement([
                'Musik', 'Olahraga', 'Film', 'Kuliner', 'Traveling',
                'Membaca', 'Gaming', 'Fotografi', 'Coding', 'Seni',
                'Hiking', 'Kopi', 'Anime', 'Basket', 'Futsal',
                'Menulis', 'Podcast', 'Fashion', 'Volunteer', 'Organisasi',
            ]),
        ];
    }
}

