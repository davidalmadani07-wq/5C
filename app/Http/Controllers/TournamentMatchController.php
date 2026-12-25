<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TournamentMatchController extends Controller
{
    public function index(Tournament $tournament): View
    {
        return view('matches.index', [
            'tournament' => $tournament,
            'semua_pertandingan' => $tournament->matches()->with(['homeTeam', 'awayTeam'])->orderBy('round')->orderBy('id')->get(),
            'klasemen' => $tournament->klasemen(),
        ]);
    }

    /** Buat jadwal setengah kompetisi: setiap tim bertemu satu kali. */
    public function store(Tournament $tournament): RedirectResponse
    {
        $pesan = DB::transaction(function () use ($tournament): ?string {
            // Dikunci supaya klik ganda tidak membuat jadwal dua kali.
            $tournament = Tournament::lockForUpdate()->findOrFail($tournament->id);
            $semua_tim = $tournament->teams()->wherePivot('status', 'approved')->orderBy('name')->get()->modelKeys();

            if ($tournament->status === 'finished') {
                return 'Turnamen sudah selesai.';
            }

            if ($tournament->matches()->exists()) {
                return 'Jadwal pertandingan sudah dibuat.';
            }

            if (count($semua_tim) < 2) {
                return 'Minimal dua tim harus diterima sebelum jadwal dibuat.';
            }

            $babak = $this->susunBabak($semua_tim);
            $jumlah_hari = (int) $tournament->start_date->diffInDays($tournament->end_date) + 1;

            foreach ($babak as $ke => $pasangan) {
                foreach ($pasangan as [$tuan_rumah, $tamu]) {
                    $tournament->matches()->create([
                        'home_team_id' => $tuan_rumah,
                        'away_team_id' => $tamu,
                        'round' => $ke + 1,
                        // Babak disebar merata dari tanggal mulai sampai selesai.
                        'match_date' => $tournament->start_date->copy()->addDays(intdiv($ke * $jumlah_hari, count($babak))),
                    ]);
                }
            }

            $tournament->update(['status' => 'ongoing']);

            return null;
        });

        return redirect()->route('tournaments.matches.index', $tournament)
            ->with($pesan ? 'error' : 'success', $pesan ?? 'Jadwal berhasil dibuat dan pendaftaran ditutup.');
    }

    /** Simpan tanggal dan skor. Skor boleh dikosongkan lagi jika salah isi. */
    public function update(Request $request, Tournament $tournament, TournamentMatch $match): RedirectResponse
    {
        if ($tournament->status === 'finished') {
            return redirect()->route('tournaments.matches.index', $tournament)->with('error', 'Turnamen sudah selesai.');
        }

        $match->update($request->validate([
            'match_date' => [
                'required', 'date_format:Y-m-d',
                'after_or_equal:'.$tournament->start_date->format('Y-m-d'),
                'before_or_equal:'.$tournament->end_date->format('Y-m-d'),
            ],
            'home_score' => ['present', 'nullable', 'required_with:away_score', 'integer', 'between:0,99'],
            'away_score' => ['present', 'nullable', 'required_with:home_score', 'integer', 'between:0,99'],
        ], [
            'match_date.*' => 'Tanggal harus di antara tanggal mulai dan selesai turnamen.',
            '*.required_with' => 'Skor kedua tim harus diisi.',
            '*' => 'Skor harus berupa angka 0 sampai 99.',
        ]));

        return redirect()->route('tournaments.matches.index', $tournament)->with('success', 'Pertandingan berhasil disimpan.');
    }

    /** Hapus seluruh jadwal selama belum ada skor, misalnya jika peserta perlu diubah. */
    public function destroy(Tournament $tournament): RedirectResponse
    {
        if ($tournament->matches()->whereNotNull('home_score')->exists()) {
            return redirect()->route('tournaments.matches.index', $tournament)
                ->with('error', 'Jadwal tidak bisa dihapus karena sudah ada skor.');
        }

        $tournament->matches()->delete();

        return redirect()->route('tournaments.matches.index', $tournament)->with('success', 'Jadwal berhasil dihapus.');
    }

    /** Tutup turnamen dan simpan posisi klasemen sebagai peringkat akhir. */
    public function finish(Tournament $tournament): RedirectResponse
    {
        $selesai = DB::transaction(function () use ($tournament): bool {
            $tournament = Tournament::lockForUpdate()->findOrFail($tournament->id);

            if ($tournament->status === 'finished'
                || $tournament->matches()->doesntExist()
                || $tournament->matches()->whereNull('home_score')->exists()) {
                return false;
            }

            foreach ($tournament->klasemen() as $urutan => $baris) {
                $tournament->teams()->updateExistingPivot($baris['tim']->id, ['final_rank' => $urutan + 1]);
            }

            return $tournament->update(['status' => 'finished']);
        });

        return redirect()->route('tournaments.matches.index', $tournament)->with(
            $selesai ? 'success' : 'error',
            $selesai ? 'Turnamen selesai dan peringkat akhir disimpan.' : 'Semua skor harus diisi sebelum turnamen diselesaikan.'
        );
    }

    /**
     * Metode lingkaran: tim pertama tetap, tim lain berputar satu posisi setiap babak.
     * Jika jumlah tim ganjil, satu tim beristirahat di setiap babak.
     *
     * @param  list<int>  $semua_tim
     * @return list<list<array{int, int}>>
     */
    private function susunBabak(array $semua_tim): array
    {
        if (count($semua_tim) % 2 === 1) {
            $semua_tim[] = null;
        }

        $jumlah = count($semua_tim);
        $babak = [];

        for ($ke = 0; $ke < $jumlah - 1; $ke++) {
            $pasangan = [];

            for ($i = 0; $i < $jumlah / 2; $i++) {
                [$a, $b] = [$semua_tim[$i], $semua_tim[$jumlah - 1 - $i]];

                if ($a !== null && $b !== null) {
                    // Tuan rumah ditukar di babak genap supaya tim pertama tidak selalu di kandang.
                    $pasangan[] = $ke % 2 === 0 ? [$a, $b] : [$b, $a];
                }
            }

            $babak[] = $pasangan;
            array_splice($semua_tim, 1, 0, [array_pop($semua_tim)]);
        }

        return $babak;
    }
}
