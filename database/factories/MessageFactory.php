<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\User;
use App\Models\UserMatch;
use Database\Factories\Concerns\ResolvesMatchParticipants;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    use ResolvesMatchParticipants;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'match_id' => UserMatch::factory(),
            'sender_id' => fn (array $attributes) => $this->pickParticipant($attributes['match_id']),
            'body' => fake()->sentence(),
            'read_at' => null,
        ];
    }

    public function configure(): static
    {
        return $this
            ->afterMaking(function (Message $message): void {
                $this->ensureParticipant($message, 'sender_id');
            })
            ->afterCreating(function (Message $message): void {
                // Hapus bagian ini jika aplikasi sudah menaikkan matches.message_count lewat observer.
                UserMatch::query()
                    ->whereKey($message->match_id)
                    ->increment('message_count');
            });
    }

    public function forMatch(UserMatch $match, User|int|null $sender = null): static
    {
        return $this
            ->for($match, 'match')
            ->state(fn (array $attributes) => [
                'sender_id' => $this->pickParticipant($match, $sender),
            ]);
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
        ]);
    }
}
