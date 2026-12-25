<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Database\Seeder;

class TournamentSeeder extends Seeder
{
    /** Satu turnamen yang sudah selesai dan satu yang masih membuka pendaftaran. */
    public function run(): void
    {
        $semua_tim = Team::orderBy('id')->get();
        $this->turnamenSelesai($semua_tim->take(4)->modelKeys());

        $terbuka = Tournament::create([
            'name' => 'Liga Intan',
            'start_date' => today()->addDays(21),
            'end_date' => today()->addDays(35),
            'registration_fee' => 250000,
            'status' => 'open',
        ]);

        // Tim pertama milik akun pelanggan contoh, jadi dibiarkan supaya bisa mencoba mendaftar.
        foreach ($semua_tim->slice(1, 4)->values() as $ke => $team) {
            $terbuka->teams()->attach($team->id, ['registered_at' => now(), 'status' => $ke < 3 ? 'approved' : 'pending']);
        }
    }

    /** @param  list<int>  $tim */
    private function turnamenSelesai(array $tim): void
    {
        $mulai = today()->subDays(30);
        $tournament = Tournament::create([
            'name' => 'Piala Banua',
            'start_date' => $mulai,
            'end_date' => $mulai->copy()->addDays(14),
            'registration_fee' => 200000,
            'status' => 'finished',
        ]);

        $tournament->teams()->attach($tim, ['registered_at' => $mulai->copy()->subDays(7), 'status' => 'approved']);

        // Babak, tuan rumah, tamu, dan skornya.
        foreach ([
            [1, 0, 3, 3, 1], [1, 1, 2, 2, 2],
            [2, 2, 0, 0, 1], [2, 3, 1, 1, 2],
            [3, 0, 1, 1, 1], [3, 2, 3, 2, 0],
        ] as [$round, $tuan_rumah, $tamu, $gol_a, $gol_b]) {
            $tournament->matches()->create([
                'home_team_id' => $tim[$tuan_rumah],
                'away_team_id' => $tim[$tamu],
                'round' => $round,
                'match_date' => $mulai->copy()->addDays(($round - 1) * 5),
                'home_score' => $gol_a,
                'away_score' => $gol_b,
            ]);
        }

        foreach ($tournament->klasemen() as $urutan => $baris) {
            $tournament->teams()->updateExistingPivot($baris['tim']->id, ['final_rank' => $urutan + 1]);
        }
    }
}
