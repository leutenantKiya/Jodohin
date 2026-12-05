<?php

namespace Database\Factories\Concerns;

use App\Models\User;
use App\Models\UserMatch;
use Illuminate\Database\Eloquent\Model;
use LogicException;

trait ResolvesMatchParticipants
{
    /**
     * Resolve both participant user IDs for a given match model or ID.
     *
     * @return array{0: int, 1: int}
     */
    protected function participantIds(UserMatch|int|null $match): array
    {
        if ($match === null) {
            throw new LogicException('Match tidak boleh null saat menentukan peserta.');
        }

        if ($match instanceof UserMatch) {
            if ($match->user_one_id === null || $match->user_two_id === null) {
                throw new LogicException('UserMatch belum memiliki user_one_id dan user_two_id.');
            }

            return [(int) $match->user_one_id, (int) $match->user_two_id];
        }

        $found = UserMatch::query()
            ->select(['id', 'user_one_id', 'user_two_id'])
            ->find($match);

        if (! $found) {
            throw new LogicException("UserMatch dengan ID {$match} tidak ditemukan.");
        }

        return [(int) $found->user_one_id, (int) $found->user_two_id];
    }

    /**
     * Pick a random participant ID or validate an explicitly preferred participant.
     */
    protected function pickParticipant(UserMatch|int|null $match, User|int|null $preferred = null): int
    {
        $participants = $this->participantIds($match);

        if ($preferred === null) {
            return fake()->randomElement($participants);
        }

        $preferredId = $preferred instanceof User ? $preferred->getKey() : (int) $preferred;

        if ($preferredId === null || ! in_array((int) $preferredId, $participants, true)) {
            throw new LogicException('User yang dipilih bukan peserta dari match ini.');
        }

        return (int) $preferredId;
    }

    /**
     * Ensure the model's actor column belongs to a participant of its match.
     */
    protected function ensureParticipant(Model $model, string $column): void
    {
        $matchId = $model->getAttribute('match_id');

        if ($matchId === null) {
            return;
        }

        $participants = $this->participantIds((int) $matchId);
        $actorId = $model->getAttribute($column);

        if ($actorId === null || ! in_array((int) $actorId, $participants, true)) {
            throw new LogicException("Atribut {$column} harus merupakan salah satu peserta dari match {$matchId}.");
        }
    }
}
