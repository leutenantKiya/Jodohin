<?php

namespace Database\Factories;

use App\Models\Block;
use App\Models\User;
use Database\Factories\Concerns\GuardsUserPairs;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Block>
 */
class BlockFactory extends Factory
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
            'blocker_id' => User::factory(),
            'blocked_id' => User::factory(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Block $block): void {
            $this->ensureDistinctUsers($block->blocker_id, $block->blocked_id, 'Block');
        });
    }

    public function between(User|int $blocker, User|int $blocked): static
    {
        $blockerId = self::userId($blocker);
        $blockedId = self::userId($blocked);
        $this->ensureDistinctUsers($blockerId, $blockedId, 'Block');

        return $this->state(fn (array $attributes) => [
            'blocker_id' => $blockerId,
            'blocked_id' => $blockedId,
        ]);
    }
}
