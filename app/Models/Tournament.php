<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Tournament extends Model
{
    use HasFactory;

    public const STATUS = [
        'open' => 'Pendaftaran dibuka',
        'ongoing' => 'Berlangsung',
        'finished' => 'Selesai',
    ];

    public const REGISTRATION_STATUS = [
        'pending' => 'Menunggu',
        'approved' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = ['name', 'start_date', 'end_date', 'registration_fee', 'status'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class)
            ->withPivot('registered_at', 'status', 'final_rank')
            ->withTimestamps();
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }

    /**
     * Klasemen dari pertandingan yang sudah dimainkan, terurut dari posisi pertama.
     *
     * @return Collection<int, array{tim: Team, main: int, menang: int, seri: int, kalah: int, gol: int, kebobolan: int, selisih: int, poin: int}>
     */
    public function klasemen(): Collection
    {
        $matches = $this->matches()->whereNotNull('home_score')->whereNotNull('away_score')->get();

        return $this->teams()->wherePivot('status', 'approved')->orderBy('name')->get()
            ->toBase()
            ->map(function (Team $team) use ($matches): array {
                // Setiap hasil ditulis dari sudut pandang tim ini: [gol, kebobolan].
                $hasil = $matches->where('home_team_id', $team->id)->map(fn (TournamentMatch $match) => [$match->home_score, $match->away_score])
                    ->concat($matches->where('away_team_id', $team->id)->map(fn (TournamentMatch $match) => [$match->away_score, $match->home_score]));
                $menang = $hasil->filter(fn (array $skor) => $skor[0] > $skor[1])->count();
                $seri = $hasil->filter(fn (array $skor) => $skor[0] === $skor[1])->count();
                $gol = (int) $hasil->sum(0);
                $kebobolan = (int) $hasil->sum(1);

                return [
                    'tim' => $team,
                    'main' => $hasil->count(),
                    'menang' => $menang,
                    'seri' => $seri,
                    'kalah' => $hasil->count() - $menang - $seri,
                    'gol' => $gol,
                    'kebobolan' => $kebobolan,
                    'selisih' => $gol - $kebobolan,
                    'poin' => $menang * 3 + $seri,
                ];
            })
            ->sortBy([['poin', 'desc'], ['selisih', 'desc'], ['gol', 'desc']])
            ->values();
    }
}
