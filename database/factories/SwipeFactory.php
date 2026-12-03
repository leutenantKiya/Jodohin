<?php

namespace Database\Factories;

use App\Models\Swipe;
use App\Models\User;
use Database\Factories\Concerns\GuardsUserPairs;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Swipe>
 */
class SwipeFactory extends Factory
{
    use GuardsUserPairs;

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

    public function configure(): static
    {
        return $this->afterMaking(function (Swipe $swipe): void {
            $this->ensureDistinctUsers($swipe->swiper_id, $swipe->target_id, 'Swipe');
        });
    }

    public function between(User|int $swiper, User|int $target): static
    {
        $swiperId = self::userId($swiper);
        $targetId = self::userId($target);
        $this->ensureDistinctUsers($swiperId, $targetId, 'Swipe');

        return $this->state(fn (array $attributes) => [
            'swiper_id' => $swiperId,
            'target_id' => $targetId,
        ]);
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
