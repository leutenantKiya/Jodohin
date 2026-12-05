<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserMatch extends Model
{
    /** @use HasFactory<\Database\Factories\UserMatchFactory> */
    use HasFactory;

    // `match` keyword di PHP 8, jadi nama model UserMatch tapi tabelnya matches
    protected $table = 'matches';

    // message_count dan unmatched_at diubah lewat Service, bukan dari input
    protected $fillable = [
        'user_one_id',
        'user_two_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (UserMatch $match): void {
            if ($match->user_one_id === null || $match->user_two_id === null) {
                return;
            }

            $one = (int) $match->user_one_id;
            $two = (int) $match->user_two_id;

            if ($one === $two) {
                throw new \LogicException('UserMatch tidak boleh menghubungkan user yang sama.');
            }

            if ($one > $two) {
                $match->user_one_id = $two;
                $match->user_two_id = $one;
            }
        });
    }

    public function userOne(): BelongsTo {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages(): HasMany {
        return $this->hasMany(Message::class, 'match_id');
    }

    public function meetups(): HasMany {
        return $this->hasMany(Meetup::class, 'match_id');
    }

    protected function casts(): array
    {
        return [
            'unmatched_at' => 'datetime',
        ];
    }
}
