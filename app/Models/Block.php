<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Block extends Model
{
    /** @use HasFactory<\Database\Factories\BlockFactory> */
    use HasFactory;

    // blocker_id terisi lewat $user->blocks()->create()
    protected $fillable = [
        'blocked_id',
    ];

    public function blocker(): BelongsTo {
        return $this->belongsTo(User::class, 'blocker_id');
    }

    public function blocked(): BelongsTo {
        return $this->belongsTo(User::class, 'blocked_id');
    }
}
