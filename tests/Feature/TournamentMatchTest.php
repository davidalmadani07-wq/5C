<?php

namespace Tests\Feature;

use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TournamentMatchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    private function turnamen(int $jumlah_tim): Tournament
    {
        $tournament = Tournament::factory()->create(['start_date' => '2027-01-01', 'end_date' => '2027-01-08', 'status' => 'open']);

        foreach (range(1, $jumlah_tim) as $ke) {
            $tournament->teams()->attach(Team::factory()->create(['name' => "Tim {$ke}"]), ['status' => 'approved']);
        }

        return $tournament;
    }

    private function skor(TournamentMatch $match, ?int $tuan_rumah, ?int $tamu): array
    {
        return ['match_date' => $match->match_date->format('Y-m-d'), 'home_score' => $tuan_rumah, 'away_score' => $tamu];
    }

    public function test_setiap_tim_bertemu_satu_kali_dan_main_sekali_per_babak(): void
    {
        foreach ([2 => 1, 4 => 3, 5 => 5] as $jumlah_tim => $jumlah_babak) {
            $tournament = $this->turnamen($jumlah_tim);
            $tournament->teams()->attach(Team::factory()->create(), ['status' => 'pending']);
            $url = "/tournaments/{$tournament->id}/matches";

            $this->post($url)->assertSessionHas('success');
            $this->post($url)->assertSessionHas('error');

            $matches = $tournament->matches()->get();
            $this->assertCount($jumlah_tim * ($jumlah_tim - 1) / 2, $matches);
            $this->assertSame($matches->count(), $matches->map(
                fn (TournamentMatch $match) => collect([$match->home_team_id, $match->away_team_id])->sort()->join('-')
            )->unique()->count());
            $this->assertCount($jumlah_babak, $matches->groupBy('round'));

            foreach ($matches->groupBy('round') as $babak) {
                $tim = $babak->flatMap(fn (TournamentMatch $match) => [$match->home_team_id, $match->away_team_id]);
                $this->assertSame($tim->count(), $tim->unique()->count());
            }

            $this->assertTrue($matches->every(fn (TournamentMatch $match) => $match->match_date->betweenIncluded('2027-01-01', '2027-01-08')));
            $this->assertSame('ongoing', $tournament->refresh()->status);
        }
    }

    public function test_jadwal_butuh_dua_tim_yang_diterima(): void
    {
        $tournament = $this->turnamen(1);

        $this->get("/tournaments/{$tournament->id}/matches")->assertOk()->assertSee('Buat Jadwal');
        $this->post("/tournaments/{$tournament->id}/matches")->assertSessionHas('error');
        $this->assertDatabaseCount('tournament_matches', 0);
        $this->assertSame('open', $tournament->refresh()->status);
    }

    public function test_klasemen_dihitung_dari_skor_dan_menjadi_peringkat_akhir(): void
    {
        $tournament = $this->turnamen(3);
        [$satu, $dua, $tiga] = $tournament->teams()->orderBy('name')->get()->all();
        $tournament->update(['status' => 'ongoing']);
        $url = "/tournaments/{$tournament->id}";

        // Tim 2 dan Tim 3 sama-sama 4 poin, tetapi selisih gol Tim 3 lebih baik.
        foreach ([[$satu, $dua, 0, 1], [$tiga, $satu, 5, 0], [$dua, $tiga, 2, 2]] as [$tuan_rumah, $tamu, $gol_a, $gol_b]) {
            $match = TournamentMatch::factory()->create([
                'tournament_id' => $tournament->id, 'home_team_id' => $tuan_rumah->id, 'away_team_id' => $tamu->id,
            ]);
            $this->post("{$url}/finish")->assertSessionHas('error');
            $this->put("{$url}/matches/{$match->id}", $this->skor($match, $gol_a, $gol_b))->assertSessionHasNoErrors();
        }

        $klasemen = $tournament->klasemen();
        $this->assertSame(['Tim 3', 'Tim 2', 'Tim 1'], $klasemen->pluck('tim.name')->all());
        $this->assertSame([4, 4, 0], $klasemen->pluck('poin')->all());
        $this->assertSame([5, 1, -6], $klasemen->pluck('selisih')->all());
        $this->assertSame([2, 2, 2], $klasemen->pluck('main')->all());

        $this->post("{$url}/finish")->assertSessionHas('success');
        $this->assertSame('finished', $tournament->refresh()->status);
        $this->assertSame(1, $tournament->teams()->find($tiga->id)->pivot->final_rank);
        $this->assertSame(3, $tournament->teams()->find($satu->id)->pivot->final_rank);

        $this->put("{$url}/matches/{$match->id}", $this->skor($match, 9, 0))->assertSessionHas('error');
        $this->assertSame(2, $match->refresh()->home_score);
        $this->get("{$url}/matches")->assertOk();
        $this->get('/standings')->assertOk()->assertSee('Juara');
    }

    public function test_skor_dan_tanggal_yang_salah_ditolak(): void
    {
        $tournament = $this->turnamen(2);
        $this->post("/tournaments/{$tournament->id}/matches");
        $match = $tournament->matches()->firstOrFail();
        $url = "/tournaments/{$tournament->id}/matches/{$match->id}";

        $this->put($url, $this->skor($match, 1, null))->assertSessionHasErrors('away_score');
        $this->put($url, $this->skor($match, -1, 0))->assertSessionHasErrors('home_score');
        $this->put($url, [...$this->skor($match, 1, 0), 'match_date' => '2027-02-01'])->assertSessionHasErrors('match_date');
        $this->put("/tournaments/{$this->turnamen(2)->id}/matches/{$match->id}", $this->skor($match, 1, 0))->assertNotFound();

        // Skor 0 - 0 dihitung sebagai sudah dimainkan, dan bisa dikosongkan lagi.
        $this->put($url, $this->skor($match, 0, 0))->assertSessionHasNoErrors();
        $this->assertTrue($match->refresh()->sudahDimainkan());
        $this->delete("/tournaments/{$tournament->id}/matches")->assertSessionHas('error');
        $this->put($url, $this->skor($match, null, null))->assertSessionHasNoErrors();
        $this->assertFalse($match->refresh()->sudahDimainkan());
    }

    public function test_peserta_dikunci_selama_ada_jadwal(): void
    {
        $tournament = $this->turnamen(2);
        $team = $tournament->teams()->firstOrFail();
        $url = "/tournaments/{$tournament->id}/teams/{$team->id}";
        $this->post("/tournaments/{$tournament->id}/matches");

        $this->delete($url)->assertSessionHas('error');
        $this->put($url, ['status' => 'rejected'])->assertSessionHas('error');
        $this->assertSame('approved', $tournament->teams()->find($team->id)->pivot->status);

        $this->delete("/tournaments/{$tournament->id}/matches")->assertSessionHas('success');
        $this->delete($url)->assertSessionHas('success');
    }

    public function test_pelanggan_hanya_bisa_melihat_klasemen(): void
    {
        $this->get('/standings')->assertOk()->assertSee('Belum ada turnamen');
        $tournament = $this->turnamen(2);
        $this->post("/tournaments/{$tournament->id}/matches");

        $this->actingAs(User::factory()->create());
        $this->get('/standings?tournament_id=999')->assertOk()->assertSee($tournament->name);
        $this->get("/tournaments/{$tournament->id}/matches")->assertForbidden();
        $this->post("/tournaments/{$tournament->id}/finish")->assertForbidden();
    }
}
