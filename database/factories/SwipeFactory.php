<?php

namespace Database\Factories;

use App\Models\Swipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Swipe>
 */
class SwipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                        'swiper_id' => User::factory(),
            'target_id' => User::factory(),
            'type' => fake()->randomElement(['like', 'pass']),
        ];
    }

    public function like(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'like']);
    }

    public function pass(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'pass']);

    }
}