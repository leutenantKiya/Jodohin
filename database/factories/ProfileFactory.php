<?php

namespace Database\Factories;

use App\Enums\PrefGender;
use App\Models\Campus;
use App\Models\Interest;
use App\Models\Profile;
use App\Models\RelationshipGoal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use LogicException;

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
        $minAge = fake()->numberBetween(18, 25);
        $bio = fake()->optional(0.8)->text(200);

        return [
            'user_id' => User::factory(),
            'birth_date' => fake()->dateTimeBetween('-30 years', '-18 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['male', 'female']),
            'bio' => $bio !== null ? Str::limit($bio, 300, '') : null,
            'photo' => 'photos/' . fake()->uuid() . '.jpg',
            'campus_id' => Campus::factory(),
            'relationship_goal_id' => RelationshipGoal::factory(),
            'lat' => fake()->latitude(-8.20, -6.10),
            'lng' => fake()->longitude(106.50, 113.00),
            'pref_gender' => fake()->randomElement(PrefGender::cases()),
            'pref_age_min' => $minAge,
            'pref_age_max' => fake()->numberBetween($minAge, 30),
            'max_distance' => fake()->randomElement([5, 10, 20, 30]),
        ];
    }

    public function male(): static
    {
        return $this->state(fn (array $attributes) => ['gender' => 'male']);
    }

    public function female(): static
    {
        return $this->state(fn (array $attributes) => ['gender' => 'female']);
    }

    public function lookingFor(PrefGender|string $gender): static
    {
        $prefGender = $gender instanceof PrefGender ? $gender : PrefGender::from($gender);

        return $this->state(fn (array $attributes) => ['pref_gender' => $prefGender]);
    }

    public function aged(int $age): static
    {
        if ($age < 18) {
            throw new LogicException('Umur minimal profil adalah 18 tahun.');
        }

        return $this->state(fn (array $attributes) => [
            'birth_date' => now()->subYears($age)->subDays(fake()->numberBetween(0, 364))->format('Y-m-d'),
        ]);
    }

    public function withoutCampus(): static
    {
        return $this->state(fn (array $attributes) => ['campus_id' => null]);
    }

    public function withoutRelationshipGoal(): static
    {
        return $this->state(fn (array $attributes) => ['relationship_goal_id' => null]);
    }

    public function withoutLocation(): static
    {
        return $this->state(fn (array $attributes) => [
            'lat' => null,
            'lng' => null,
        ]);
    }

    public function withInterests(int $count = 3): static
    {
        return $this->afterCreating(function (Profile $profile) use ($count): void {
            if ($count <= 0) {
                return;
            }

            $existingIds = Interest::query()
                ->inRandomOrder()
                ->limit($count)
                ->pluck('id');

            $missing = $count - $existingIds->count();

            if ($missing > 0) {
                $newIds = Interest::factory()
                    ->count($missing)
                    ->create()
                    ->pluck('id');

                $existingIds = $existingIds->merge($newIds);
            }

            $profile->interests()->syncWithoutDetaching($existingIds->all());
        });
    }
}
