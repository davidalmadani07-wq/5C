<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory;

    /** Jumlah pemain paling sedikit untuk mengikuti turnamen. */
    public const MIN_PEMAIN = 7;

    protected $fillable = ['user_id', 'name', 'logo'];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    // Many-to-Many + data pivot
    public function tournaments(): BelongsToMany
    {
        return $this->belongsToMany(Tournament::class)
            ->withPivot('registered_at', 'status', 'final_rank')
            ->withTimestamps();
    }
}
