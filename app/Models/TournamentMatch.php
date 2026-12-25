<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Bernama TournamentMatch karena "match" adalah kata kunci PHP. */
class TournamentMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id', 'home_team_id', 'away_team_id',
        'round', 'match_date', 'home_score', 'away_score',
    ];

    protected $casts = ['match_date' => 'date'];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function sudahDimainkan(): bool
    {
        return $this->home_score !== null && $this->away_score !== null;
    }
}
