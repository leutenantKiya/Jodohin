<?php

namespace Database\Factories\Concerns;

use App\Models\User;
use LogicException;

trait GuardsUserPairs
{
    /**
     * Resolve a User model or ID into an integer primary key.
     */
    protected static function userId(User|int|null $user): ?int
    {
        if ($user === null) {
            return null;
        }

        if ($user instanceof User) {
            return $user->getKey() !== null ? (int) $user->getKey() : null;
        }

        return (int) $user;
    }

    /**
     * Ensure two user references do not resolve to the same user ID.
     */
    protected function ensureDistinctUsers(User|int|null $first, User|int|null $second, string $context = 'Pasangan user'): void
    {
        $firstId = static::userId($first);
        $secondId = static::userId($second);

        if ($firstId !== null && $secondId !== null && $firstId === $secondId) {
            throw new LogicException("{$context} tidak boleh menghubungkan user yang sama (user ID {$firstId}).");
        }
    }
}
