<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Team::all() as $team) {
            foreach (['GK', 'DEF', 'DEF', 'MID', 'MID', 'FWD', 'FWD'] as $ke => $position) {
                Player::factory()->create([
                    'team_id' => $team->id,
                    'jersey_number' => $ke + 1,
                    'position' => $position,
                ]);
            }
        }
    }
}
