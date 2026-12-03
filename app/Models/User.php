<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // relation to profile
    public function profile(): HasOne {
        return $this->hasOne(Profile::class, 'user_id');
    }


    // relation to swipers 
    public function swipes(): HasMany {
        return $this->hasMany(Swipe::class, 'swiper_id');
    }

    // relation to message relay
    public function sentMessages(): HasMany {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // check any blocked user by user
    public function blocks(): HasMany {
        return $this->hasMany(Block::class, 'blocker_id');
    }

    public function sentMeetups(): HasMany {
        return $this->hasMany(Meetup::class, 'inviter_id');
    }

    public function reports(): HasMany {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    // 
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'banned_at' => 'datetime',
        ];
    }
}
