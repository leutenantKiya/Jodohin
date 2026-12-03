<?php

namespace Database\Factories;

use App\Models\Interest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Interest>
 */
class InterestFactory extends Factory
{
    /**
     * Daftar minat standar untuk master data.
     */
    public const NAMES = [
        'Musik', 'Olahraga', 'Film', 'Kuliner', 'Traveling',
        'Membaca', 'Gaming', 'Fotografi', 'Coding', 'Seni',
        'Hiking', 'Kopi', 'Anime', 'Basket', 'Futsal',
        'Menulis', 'Podcast', 'Fashion', 'Volunteer', 'Organisasi',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => Str::limit(Str::title(fake()->unique()->words(2, true)), 50, ''),
        ];
    }
}
