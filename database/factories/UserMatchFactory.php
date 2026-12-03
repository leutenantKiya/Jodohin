<?php

namespace Database\Factories;

use App\Models\Swipe;
use App\Models\User;
use App\Models\UserMatch;
use Database\Factories\Concerns\GuardsUserPairs;
use Illuminate\Database\Eloquent\Factories\Factory;
use LogicException;

/**
 * @extends Factory<UserMatch>
 */
class UserMatchFactory extends Factory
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
            'user_one_id' => User::factory(),
            'user_two_id' => User::factory(),
            'message_count' => 0,
            'unmatched_at' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (UserMatch $match): void {
            $this->ensureDistinctUsers($match->user_one_id, $match->user_two_id, 'UserMatch');

            if ($match->user_one_id !== null && $match->user_two_id !== null) {
                [$one, $two] = self::orderedPair((int) $match->user_one_id, (int) $match->user_two_id);
                $match->user_one_id = $one;
                $match->user_two_id = $two;
            }
        });
    }

    /**
     * Return user IDs ordered as [smaller_id, larger_id].
     *
     * @return array{0: int, 1: int}
     */
    public static function orderedPair(User|int $a, User|int $b): array
    {
        $idA = self::userId($a);
        $idB = self::userId($b);

        if ($idA === null || $idB === null) {
            throw new LogicException('User harus sudah tersimpan (memiliki ID) untuk dipasangkan ke UserMatch.');
        }

        if ($idA === $idB) {
            throw new LogicException("UserMatch tidak boleh menghubungkan user yang sama (user ID {$idA}).");
        }

        return $idA < $idB ? [$idA, $idB] : [$idB, $idA];
    }

    public function between(User|int $a, User|int $b): static
    {
        [$one, $two] = self::orderedPair($a, $b);

        return $this->state(fn (array $attributes) => [
            'user_one_id' => $one,
            'user_two_id' => $two,
        ]);
    }

    public function unmatched(): static
    {
        return $this->state(fn (array $attributes) => [
            'unmatched_at' => now(),
        ]);
    }

    public function withMutualLikes(): static
    {
        return $this->afterCreating(function (UserMatch $match): void {
            $now = now();

            Swipe::query()->upsert(
                [
                    [
                        'swiper_id' => $match->user_one_id,
                        'target_id' => $match->user_two_id,
                        'type' => 'like',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'swiper_id' => $match->user_two_id,
                        'target_id' => $match->user_one_id,
                        'type' => 'like',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ],
                ['swiper_id', 'target_id'],
                ['type', 'updated_at']
            );
        });
    }
}
