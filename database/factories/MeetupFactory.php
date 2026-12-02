<?php

namespace Database\Factories;

use App\Models\Meetup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Meetup>
 */
class MeetupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'match_id' => UserMatch::factory(),
            // pengundang harus salah satu anggota match
            'inviter_id' => function (array $attributes) {
                $match = UserMatch::find($attributes['match_id']);

                return fake()->randomElement([$match->user_one_id, $match->user_two_id]);
            },
            'place_id' => Place::factory(),
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+2 weeks'),
            'status' => 'pending',
        ];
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
}
