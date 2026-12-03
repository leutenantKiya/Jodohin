<?php

namespace Database\Factories;

use App\Models\RelationshipGoal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RelationshipGoal>
 */
class RelationshipGoalFactory extends Factory
{
    /**
     * Daftar tujuan hubungan standar untuk master data.
     */
    public const GOALS = [
        'Pacaran serius',
        'Teman ngobrol',
        'Teman belajar',
        'Masih mencari tahu',
        'Santai dulu',
        'Teman jalan',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(self::GOALS),
        ];
    }
}
