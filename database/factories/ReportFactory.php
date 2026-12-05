<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\User;
use Database\Factories\Concerns\GuardsUserPairs;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    use GuardsUserPairs;

    /**
     * Daftar alasan laporan standar (maksimal 50 karakter).
     */
    public const REASONS = [
        'Spam atau promosi',
        'Akun palsu',
        'Pelecehan di chat',
        'Konten tidak pantas',
        'Perilaku mencurigakan',
    ];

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
            'reason' => Str::limit(fake()->randomElement(self::REASONS), 50, ''),
            'note' => fake()->optional()->sentence(),
            'status' => 'baru',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Report $report): void {
            $this->ensureDistinctUsers($report->reporter_id, $report->reported_id, 'Report');
        });
    }

    public function by(User|int $reporter): static
    {
        if ($reporter instanceof User) {
            return $this->for($reporter, 'reporter');
        }

        return $this->state(fn (array $attributes) => [
            'reporter_id' => $reporter,
        ]);
    }

    public function against(User|int $reported): static
    {
        if ($reported instanceof User) {
            return $this->for($reported, 'reported');
        }

        return $this->state(fn (array $attributes) => [
            'reported_id' => $reported,
        ]);
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'selesai']);
    }

    public function ignored(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'diabaikan']);
    }
}
