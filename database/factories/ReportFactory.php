<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reporter_id' => User::factory(),
            'reported_id' => User::factory(),
            'reason' => fake()->randomElement(['spam', 'akun palsu', 'pelecehan', 'konten tidak pantas']),
            'note' => fake()->optional()->sentence(),
            'status' => 'baru',
        ];
    }

    public function selesai(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'selesai']);
    }

    public function diabaikan(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'diabaikan']);
    }
}
