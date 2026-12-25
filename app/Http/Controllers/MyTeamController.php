<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Tim milik pengguna yang sedang login. Tim milik orang lain selalu ditolak. */
class MyTeamController extends Controller
{
    public function index(Request $request): View
    {
        return view('my-teams.index', [
            'semua_tim' => $request->user()->teams()->withCount(['players', 'tournaments'])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $team = $request->user()->teams()->create($this->validasiNama($request));

        return redirect()->route('my-teams.show', $team)->with('success', 'Tim berhasil dibuat. Sekarang tambahkan pemainnya.');
    }

    public function show(Request $request, Team $team): View
    {
        $this->pastikanMilikSendiri($request, $team);

        return view('my-teams.show', [
            'team' => $team,
            'semua_pemain' => $team->players()->orderBy('jersey_number')->get(),
            'semua_turnamen' => $team->tournaments()->orderByDesc('start_date')->get(),
            'turnamen_tersedia' => Tournament::where('status', 'open')
                ->whereDoesntHave('teams', fn ($query) => $query->whereKey($team->id))
                ->orderBy('start_date')
                ->get(),
        ]);
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $team);
        $team->update($this->validasiNama($request));

        return redirect()->route('my-teams.show', $team)->with('success', 'Nama tim berhasil diubah.');
    }

    /** Pemain tim ikut terhapus (cascade), jadi tim yang terdaftar di turnamen dilindungi. */
    public function destroy(Request $request, Team $team): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $team);

        if ($team->tournaments()->exists()) {
            return $this->gagal($team, 'Tim tidak bisa dihapus karena terdaftar di turnamen.');
        }

        $team->delete();

        return redirect()->route('my-teams.index')->with('success', 'Tim berhasil dihapus.');
    }

    public function storePlayer(Request $request, Team $team): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $team);

        $team->players()->create($request->validateWithBag('pemain', [
            'name' => ['required', 'string', 'max:255'],
            'jersey_number' => ['required', 'integer', 'between:1,99', Rule::unique('players')->where('team_id', $team->id)],
            'position' => ['required', Rule::in(array_keys(Player::POSITION))],
        ], [
            'name.*' => 'Nama pemain wajib diisi, maksimal 255 karakter.',
            'jersey_number.unique' => 'Nomor punggung sudah dipakai di tim ini.',
            'jersey_number.*' => 'Nomor punggung harus antara 1 dan 99.',
            'position.*' => 'Posisi wajib dipilih.',
        ]));

        return redirect()->route('my-teams.show', $team)->with('success', 'Pemain berhasil ditambahkan.');
    }

    public function destroyPlayer(Request $request, Team $team, Player $player): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $team);

        if ($team->players()->count() <= Team::MIN_PEMAIN && $team->tournaments()->where('tournaments.status', '!=', 'finished')->exists()) {
            return $this->gagal($team, 'Tim yang sedang mengikuti turnamen harus memiliki minimal '.Team::MIN_PEMAIN.' pemain.');
        }

        $player->delete();

        return redirect()->route('my-teams.show', $team)->with('success', 'Pemain berhasil dihapus.');
    }

    /** Daftar ke turnamen. Statusnya menunggu sampai admin menerima. */
    public function register(Request $request, Team $team): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $team);

        $data = $request->validateWithBag('turnamen', [
            'tournament_id' => [
                'required', 'integer',
                Rule::exists('tournaments', 'id')->where('status', 'open'),
                Rule::unique('team_tournament')->where('team_id', $team->id),
            ],
        ], [
            'tournament_id.required' => 'Turnamen wajib dipilih.',
            'tournament_id.unique' => 'Tim sudah terdaftar di turnamen ini.',
            'tournament_id.*' => 'Pendaftaran turnamen ini tidak dibuka.',
        ]);

        if ($team->players()->count() < Team::MIN_PEMAIN) {
            return $this->gagal($team, 'Tim harus memiliki minimal '.Team::MIN_PEMAIN.' pemain untuk mendaftar.');
        }

        $team->tournaments()->attach($data['tournament_id'], ['registered_at' => now(), 'status' => 'pending']);

        return redirect()->route('my-teams.show', $team)->with('success', 'Pendaftaran terkirim dan menunggu persetujuan admin.');
    }

    public function withdraw(Request $request, Team $team, Tournament $tournament): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $team);
        $pendaftaran = $team->tournaments()->findOrFail($tournament->id);

        if ($pendaftaran->pivot->status !== 'pending') {
            return $this->gagal($team, 'Hanya pendaftaran yang masih menunggu yang bisa dibatalkan.');
        }

        $team->tournaments()->detach($tournament->id);

        return redirect()->route('my-teams.show', $team)->with('success', 'Pendaftaran berhasil dibatalkan.');
    }

    /** @return array{name: string} */
    private function validasiNama(Request $request): array
    {
        return $request->validate(['name' => ['required', 'string', 'max:255']], [
            'name.required' => 'Nama tim wajib diisi.',
            'name.*' => 'Nama tim maksimal 255 karakter.',
        ]);
    }

    private function pastikanMilikSendiri(Request $request, Team $team): void
    {
        abort_unless($team->manager()->is($request->user()), 403, 'Tim ini bukan milik Anda.');
    }

    private function gagal(Team $team, string $pesan): RedirectResponse
    {
        return redirect()->route('my-teams.show', $team)->with('error', $pesan);
    }
}
