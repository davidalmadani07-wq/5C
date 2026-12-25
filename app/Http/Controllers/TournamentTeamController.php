<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TournamentTeamController extends Controller
{
    /** Daftarkan tim: menambah satu baris di tabel pivot team_tournament. */
    public function store(Request $request, Tournament $tournament): RedirectResponse
    {
        if ($tournament->status !== 'open') {
            return redirect()->route('tournaments.show', $tournament)->with('error', 'Pendaftaran turnamen sudah ditutup.');
        }

        $data = $request->validate([
            'team_id' => [
                'required', 'integer', 'exists:teams,id',
                Rule::unique('team_tournament')->where('tournament_id', $tournament->id),
            ],
        ], [
            'team_id.required' => 'Tim wajib dipilih.',
            'team_id.unique' => 'Tim sudah terdaftar di turnamen ini.',
            'team_id.*' => 'Tim tidak ditemukan.',
        ]);

        $tournament->teams()->attach($data['team_id'], ['registered_at' => now(), 'status' => 'pending']);

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Tim berhasil didaftarkan.');
    }

    /** Ubah data pivot: status pendaftaran dan peringkat akhir. */
    public function update(Request $request, Tournament $tournament, Team $team): RedirectResponse
    {
        $peserta = $tournament->teams()->findOrFail($team->id);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Tournament::REGISTRATION_STATUS))],
            'final_rank' => [
                'nullable', 'integer', 'between:1,100', 'prohibited_unless:status,approved',
                Rule::unique('team_tournament')->where('tournament_id', $tournament->id)->ignore($team->id, 'team_id'),
            ],
        ], [
            'status.*' => 'Status pendaftaran tidak valid.',
            'final_rank.integer' => 'Peringkat harus berupa angka.',
            'final_rank.between' => 'Peringkat harus antara 1 dan 100.',
            'final_rank.prohibited_unless' => 'Peringkat hanya untuk tim yang diterima.',
            'final_rank.unique' => 'Peringkat sudah dipakai tim lain.',
        ]);

        if ($data['status'] !== $peserta->pivot->status && $tournament->matches()->exists()) {
            return $this->terkunci($tournament);
        }

        $tournament->teams()->updateExistingPivot($team->id, [
            'status' => $data['status'],
            'final_rank' => $data['final_rank'] ?? null,
        ]);

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Data peserta berhasil diubah.');
    }

    public function destroy(Tournament $tournament, Team $team): RedirectResponse
    {
        if ($tournament->matches()->exists()) {
            return $this->terkunci($tournament);
        }

        $tournament->teams()->detach($team->id);

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Tim berhasil dikeluarkan dari turnamen.');
    }

    private function terkunci(Tournament $tournament): RedirectResponse
    {
        return redirect()->route('tournaments.show', $tournament)
            ->with('error', 'Peserta tidak bisa diubah karena jadwal pertandingan sudah dibuat.');
    }
}
