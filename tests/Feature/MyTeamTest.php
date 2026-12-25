<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyTeamTest extends TestCase
{
    use RefreshDatabase;

    private User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pelanggan = User::factory()->create();
        $this->actingAs($this->pelanggan);
    }

    private function tim(int $jumlah_pemain = 0, ?User $manajer = null): Team
    {
        $team = Team::factory()->create(['user_id' => ($manajer ?? $this->pelanggan)->id]);
        Player::factory($jumlah_pemain)->sequence(fn ($seq) => ['jersey_number' => $seq->index + 1])->create(['team_id' => $team->id]);

        return $team;
    }

    public function test_pelanggan_mengelola_tim_dan_pemainnya(): void
    {
        // user_id dari form diabaikan: tim selalu milik pengguna yang login.
        $this->post('/my-teams', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/my-teams', ['name' => 'Tim Baru', 'user_id' => User::factory()->create()->id])->assertSessionHas('success');
        $team = $this->pelanggan->teams()->firstOrFail();
        $url = "/my-teams/{$team->id}";

        $pemain = ['name' => 'Andi', 'jersey_number' => 10, 'position' => 'FWD'];
        $this->post("{$url}/players", $pemain)->assertSessionHas('success');
        $this->post("{$url}/players", $pemain)->assertSessionHasErrorsIn('pemain', 'jersey_number');
        $this->put($url, ['name' => 'Tim Hebat'])->assertSessionHas('success');

        $this->get('/my-teams')->assertOk()->assertSee('Tim Hebat')->assertSee('1 pemain');
        $this->get($url)->assertOk()->assertSee('Andi')->assertSee('6 pemain lagi');

        $this->delete("{$url}/players/{$team->players()->first()->id}")->assertSessionHas('success');
        $this->delete($url)->assertRedirect('/my-teams');
        $this->assertModelMissing($team);
    }

    public function test_pendaftaran_turnamen_menunggu_admin_dan_bisa_dibatalkan(): void
    {
        $team = $this->tim(6);
        $terbuka = Tournament::factory()->create(['status' => 'open']);
        $tertutup = Tournament::factory()->create(['status' => 'ongoing']);
        $url = "/my-teams/{$team->id}";

        $this->post("{$url}/tournaments", ['tournament_id' => $terbuka->id])->assertSessionHas('error');
        Player::factory()->create(['team_id' => $team->id, 'jersey_number' => 7]);
        $this->post("{$url}/tournaments", ['tournament_id' => $tertutup->id])->assertSessionHasErrorsIn('turnamen', 'tournament_id');
        $this->post("{$url}/tournaments", ['tournament_id' => $terbuka->id, 'status' => 'approved'])->assertSessionHas('success');
        $this->post("{$url}/tournaments", ['tournament_id' => $terbuka->id])->assertSessionHasErrorsIn('turnamen', 'tournament_id');
        $this->assertSame('pending', $team->tournaments()->first()->pivot->status);

        // Selama terdaftar: tim tidak bisa dihapus dan pemain tidak boleh kurang dari tujuh.
        $this->delete($url)->assertSessionHas('error');
        $this->delete("{$url}/players/{$team->players()->first()->id}")->assertSessionHas('error');
        $this->assertSame(7, $team->players()->count());

        $this->delete("{$url}/tournaments/{$terbuka->id}")->assertSessionHas('success');
        $this->assertSame(0, $team->tournaments()->count());

        $team->tournaments()->attach($terbuka->id, ['status' => 'approved']);
        $this->delete("{$url}/tournaments/{$terbuka->id}")->assertSessionHas('error');
        $this->assertSame(1, $team->tournaments()->count());
    }

    public function test_tim_orang_lain_tidak_bisa_dibuka_atau_diubah(): void
    {
        $lain = $this->tim(7, User::factory()->create());
        $milik_sendiri = $this->tim();
        $tournament = Tournament::factory()->create(['status' => 'open']);
        $url = "/my-teams/{$lain->id}";
        $pemain_lain = $lain->players()->first();

        $this->get('/my-teams')->assertDontSee($lain->name);
        $this->get($url)->assertForbidden();
        $this->put($url, ['name' => 'x'])->assertForbidden();
        $this->delete($url)->assertForbidden();
        $this->post("{$url}/players", [])->assertForbidden();
        $this->delete("{$url}/players/{$pemain_lain->id}")->assertForbidden();
        $this->post("{$url}/tournaments", ['tournament_id' => $tournament->id])->assertForbidden();
        $this->delete("/my-teams/{$milik_sendiri->id}/players/{$pemain_lain->id}")->assertNotFound();
        $this->assertModelExists($pemain_lain);
    }
}
