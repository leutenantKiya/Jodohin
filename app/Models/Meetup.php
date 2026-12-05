<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Meetup extends Model
{
    /** @use HasFactory<\Database\Factories\MeetupFactory> */
    use HasFactory;

    protected $table = 'meetups';

    // status di set lewat servis 
    protected $fillable = [
        'inviter_id',
        'place_id',
        'scheduled_at',
    ];

    public function place() : BelongsTo {
        return $this->belongsTo(Place::class, 'place_id');
    }

    public function inviter() : BelongsTo {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    public function match() : BelongsTo {
        return $this->belongsTo(UserMatch::class, 'match_id');
    }

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }
}
