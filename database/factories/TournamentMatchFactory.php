<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TournamentMatch>
 */
class TournamentMatchFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tournament_id' => Tournament::factory()->state(['status' => 'ongoing']),
            'home_team_id' => Team::factory(),
            'away_team_id' => Team::factory(),
            'round' => 1,
            'match_date' => fn (array $attributes) => Tournament::find($attributes['tournament_id'])->start_date,
        ];
    }
}
