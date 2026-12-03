<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use ReflectionFunction;
use ReflectionNamedType;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Daftar alasan ban default (maksimal 50 karakter).
     */
    public const BAN_REASONS = [
        'Mengirim spam berulang kali',
        'Menggunakan foto atau identitas palsu',
        'Melakukan pelecehan di chat',
        'Melanggar pedoman komunitas Jodohin',
    ];

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'member',
            'banned_at' => null,
            'ban_reason' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the user is an administrator.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is banned with a timestamp and reason.
     */
    public function banned(?string $reason = null): static
    {
        return $this->state(fn (array $attributes) => [
            'banned_at' => now(),
            'ban_reason' => Str::limit($reason ?? fake()->randomElement(self::BAN_REASONS), 50, ''),
        ]);
    }

    /**
     * Attach a profile to the created user via has(..., 'profile').
     */
    public function withProfile(?callable $callback = null): static
    {
        $profileFactory = Profile::factory();

        if ($callback !== null) {
            $reflection = new ReflectionFunction(Closure::fromCallable($callback));
            $firstParam = $reflection->getParameters()[0] ?? null;
            $type = $firstParam?->getType();

            if ($type instanceof ReflectionNamedType && $type->getName() === 'array') {
                $profileFactory = $profileFactory->state($callback);
            } else {
                $modified = $callback($profileFactory);

                if ($modified instanceof ProfileFactory) {
                    $profileFactory = $modified;
                } elseif (is_array($modified)) {
                    $profileFactory = $profileFactory->state($modified);
                }
            }
        }

        return $this->has($profileFactory, 'profile');
    }
}
