<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'birth_date' => fake()->dateTimeBetween('-26 years', '-18 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['male', 'female']),
            'bio' => fake()->optional(0.8)->text(200),
            'photo' => 'photos/' . fake()->uuid() . '.jpg',
            'campus_id' => Campus::factory(),
            'relationship_goal_id' => RelationshipGoal::factory(),
            'lat' => fake()->latitude(-7.85, -7.70),
            'lng' => fake()->longitude(110.30, 110.45),
            'pref_gender' => fake()->randomElement(['male', 'female', 'all']),
            'pref_age_min' => 18,
            'pref_age_max' => fake()->numberBetween(22, 30),
            'max_distance' => fake()->randomElement([5, 10, 20, 30]),
        ];
    }
}