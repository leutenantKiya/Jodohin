<?php

namespace Database\Factories;

use App\Models\Meetup;
use App\Models\Place;
use App\Models\Profile;
use App\Models\User;
use App\Models\UserMatch;
use Database\Factories\Concerns\ResolvesMatchParticipants;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Meetup>
 */
class MeetupFactory extends Factory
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
            // Pengundang harus salah satu anggota match
            'inviter_id' => fn (array $attributes) => $this->pickParticipant($attributes['match_id']),
            'place_id' => function (array $attributes) {
                $participantIds = $this->participantIds($attributes['match_id']);

                $campusIds = Profile::query()
                    ->whereIn('user_id', $participantIds)
                    ->whereNotNull('campus_id')
                    ->pluck('campus_id');

                if ($campusIds->isNotEmpty()) {
                    $placeId = Place::query()
                        ->whereIn('campus_id', $campusIds)
                        ->inRandomOrder()
                        ->value('id');

                    if ($placeId !== null) {
                        return $placeId;
                    }
                }

                return Place::factory();
            },
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+30 days'),
            'status' => 'pending',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Meetup $meetup): void {
            $this->ensureParticipant($meetup, 'inviter_id');
        });
    }

    public function forMatch(UserMatch $match, User|int|null $sender = null): static
    {
        return $this
            ->for($match, 'match')
            ->state(fn (array $attributes) => [
                'inviter_id' => $this->pickParticipant($match, $sender),
            ]);
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'accepted']);
    }

    public function declined(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'declined']);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'cancelled']);
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'scheduled_at' => fake()->dateTimeBetween('-30 days', '-1 day'),
        ]);
    }

    public function at(Place $place): static
    {
        return $this->for($place, 'place');
    }
}
