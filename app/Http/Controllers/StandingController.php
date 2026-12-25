<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StandingController extends Controller
{
    /** Klasemen dan hasil pertandingan untuk semua pengguna, tanpa tombol ubah. */
    public function index(Request $request): View
    {
        $semua_turnamen = Tournament::has('matches')->orderByDesc('start_date')->orderByDesc('id')->get();
        $tournament = $semua_turnamen->find($request->integer('tournament_id')) ?? $semua_turnamen->first();

        return view('standings.index', [
            'semua_turnamen' => $semua_turnamen,
            'tournament' => $tournament,
            'klasemen' => $tournament?->klasemen(),
            'semua_pertandingan' => $tournament?->matches()->with(['homeTeam', 'awayTeam'])->orderBy('round')->orderBy('id')->get(),
        ]);
    }
}
