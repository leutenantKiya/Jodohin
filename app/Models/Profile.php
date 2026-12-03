<?php

namespace App\Models;

use App\Enums\PrefGender;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Profile extends Model
{
    /** @use HasFactory<\Database\Factories\ProfileFactory> */
    use HasFactory;

    protected $table = 'profiles';
    protected $fillable = [
        'birth_date',
        'gender',
        'bio',
        'photo',
        'campus_id', 
        'relationship_goal_id', 
        'lat', 
        'lng', 
        'pref_gender', 
        'pref_age_min', 
        'pref_age_max',
        'max_distance'
    ];

    protected $hidden = [
        'campus_id',
        'relationship_goal_id',
        'lat',
        'lng'
    ];

    // belongs to user ->user_id
    public function user(): BelongsTo{
        return $this->belongsTo(User::class, 'user_id');
    }

    // belongs to campus -> campus_id
    public function campus() : BelongsTo {
        return $this->belongsTo(Campus::class, 'campus_id');
    }

    // belongs to relationshipGoal
    // save the goal
    public function relationshipGoal() : BelongsTo {
        return $this->belongsTo(RelationshipGoal::class, 'relationship_goal_id');
    }

    //  belongs to many interests
    public function interests(): BelongsToMany {
        // profile udah foreignId() jd ga perlu tahu reference ke mana lagi
        return $this->belongsToMany(Interest::class);
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'lat' => 'decimal:7',
            'lng' => 'decimal:7',
            'pref_gender' => PrefGender::class,
        ];
    }
}
