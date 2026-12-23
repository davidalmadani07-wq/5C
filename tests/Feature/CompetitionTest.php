<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompetitionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_semua_halaman_bisa_dibuka_dengan_data_seeder(): void
    {
        $this->seed();
        [$team, $player, $tournament] = [Team::first()->id, Player::first()->id, Tournament::first()->id];

        foreach ([
            '/', '/teams', '/teams/create', "/teams/{$team}/edit",
            '/players', '/players/create', "/players/{$player}/edit",
            '/tournaments', '/tournaments/create', "/tournaments/{$tournament}", "/tournaments/{$tournament}/edit",
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_crud_tim(): void
    {
        $manajer = User::factory()->create(['name' => 'Budi Santoso']);

        $this->post('/teams', [])->assertSessionHasErrors(['user_id', 'name']);
        $this->post('/teams', ['user_id' => $manajer->id, 'name' => 'FC Banua'])->assertRedirect('/teams');
        $team = Team::firstOrFail();

        $this->put("/teams/{$team->id}", ['user_id' => $manajer->id, 'name' => 'FC Martapura'])->assertSessionHasNoErrors();
        $this->get('/teams?cari=Budi')->assertSee('FC Martapura');

        $tournament = Tournament::factory()->create();
        $tournament->teams()->attach($team);
        $this->delete("/teams/{$team->id}")->assertSessionHas('error');
        $this->assertModelExists($team);

        $tournament->teams()->detach($team);
        $player = Player::factory()->create(['team_id' => $team->id]);
        $this->delete("/teams/{$team->id}")->assertSessionHas('success');
        $this->assertModelMissing($team);
        $this->assertModelMissing($player);
    }

    public function test_crud_pemain_dengan_nomor_punggung_unik_per_tim(): void
    {
        [$tim_a, $tim_b] = Team::factory(2)->create();
        $data = ['team_id' => $tim_a->id, 'name' => 'Andi', 'jersey_number' => 10, 'position' => 'FWD'];

        $this->post('/players', $data)->assertRedirect('/players');
        $player = Player::firstOrFail();

        $this->post('/players', $data)->assertSessionHasErrors(['jersey_number' => 'Nomor punggung sudah dipakai di tim ini.']);
        $this->post('/players', [...$data, 'jersey_number' => 100, 'position' => 'XX'])->assertSessionHasErrors(['jersey_number', 'position']);
        $this->post('/players', [...$data, 'team_id' => $tim_b->id, 'name' => 'Beni'])->assertSessionHasNoErrors();

        $this->put("/players/{$player->id}", [...$data, 'name' => 'Andika'])->assertSessionHasNoErrors();
        $this->get("/players?team_id={$tim_a->id}")->assertSee('Andika')->assertDontSee('Beni');

        $this->delete("/players/{$player->id}")->assertRedirect('/players');
        $this->assertModelMissing($player);
    }

    public function test_crud_turnamen(): void
    {
        $data = [
            'name' => 'Piala Banua', 'start_date' => '2027-01-10', 'end_date' => '2027-01-17',
            'registration_fee' => 250000, 'status' => 'open',
        ];

        $this->post('/tournaments', [...$data, 'end_date' => '2027-01-09'])->assertSessionHasErrors('end_date');
        $this->post('/tournaments', $data)->assertRedirect('/tournaments');
        $tournament = Tournament::firstOrFail();
        $this->assertSame(250000, $tournament->registration_fee);

        $this->put("/tournaments/{$tournament->id}", [...$data, 'status' => 'ongoing'])->assertSessionHasNoErrors();
        $this->get('/tournaments?status=ongoing')->assertSee('Piala Banua');
        $this->get('/tournaments?status=open')->assertSee('Data turnamen tidak ditemukan.');

        $tournament->teams()->attach($team = Team::factory()->create());
        $this->delete("/tournaments/{$tournament->id}")->assertSessionHas('error');
        $tournament->teams()->detach($team);
        $this->delete("/tournaments/{$tournament->id}")->assertSessionHas('success');
        $this->assertModelMissing($tournament);
    }

    public function test_pendaftaran_tim_ke_turnamen(): void
    {
        $tournament = Tournament::factory()->create(['status' => 'open']);
        [$juara, $lain] = Team::factory(2)->create();
        $url = "/tournaments/{$tournament->id}/teams";

        $this->post($url, ['team_id' => $juara->id])->assertSessionHas('success');
        $this->post($url, ['team_id' => $juara->id])->assertSessionHasErrors(['team_id' => 'Tim sudah terdaftar di turnamen ini.']);
        $this->assertDatabaseHas('team_tournament', ['team_id' => $juara->id, 'status' => 'pending']);

        // Tim yang belum terdaftar tidak punya data peserta untuk diubah.
        $this->put("{$url}/{$lain->id}", ['status' => 'approved'])->assertNotFound();

        $this->put("{$url}/{$juara->id}", ['status' => 'pending', 'final_rank' => 1])->assertSessionHasErrors('final_rank');
        $this->put("{$url}/{$juara->id}", ['status' => 'approved', 'final_rank' => 1])->assertSessionHasNoErrors();
        $this->put("{$url}/{$juara->id}", ['status' => 'approved', 'final_rank' => 1])->assertSessionHasNoErrors();

        $this->post($url, ['team_id' => $lain->id])->assertSessionHasNoErrors();
        $this->put("{$url}/{$lain->id}", ['status' => 'approved', 'final_rank' => 1])
            ->assertSessionHasErrors(['final_rank' => 'Peringkat sudah dipakai tim lain.']);

        $this->delete("{$url}/{$lain->id}")->assertSessionHas('success');
        $tournament->update(['status' => 'finished']);
        $this->post($url, ['team_id' => $lain->id])->assertSessionHas('error');
        $this->assertDatabaseCount('team_tournament', 1);
    }
}
