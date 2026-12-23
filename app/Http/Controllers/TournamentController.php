<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TournamentController extends Controller
{
    /** @var array<string, string> */
    private array $pesan = [
        'name.required' => 'Nama turnamen wajib diisi.',
        'name.max' => 'Nama turnamen maksimal 255 karakter.',
        'start_date.required' => 'Tanggal mulai wajib diisi.',
        'start_date.date_format' => 'Format tanggal mulai tidak valid.',
        'end_date.required' => 'Tanggal selesai wajib diisi.',
        'end_date.date_format' => 'Format tanggal selesai tidak valid.',
        'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        'registration_fee.required' => 'Biaya pendaftaran wajib diisi.',
        'registration_fee.integer' => 'Biaya pendaftaran harus berupa angka bulat.',
        'registration_fee.between' => 'Biaya pendaftaran harus antara Rp0 dan Rp100.000.000.',
        'status.required' => 'Status wajib dipilih.',
        'status.in' => 'Status tidak valid.',
    ];

    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();
        $status = $request->string('status')->value();

        $semua_turnamen = Tournament::withCount('teams')
            ->when($cari !== '', fn ($query) => $query->where('name', 'like', "%{$cari}%"))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('start_date')
            ->paginate(5)
            ->withQueryString();

        return view('tournaments.index', compact('semua_turnamen', 'cari', 'status'));
    }

    public function create(): View
    {
        return view('tournaments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Tournament::create($request->validate($this->aturan(), $this->pesan));

        return redirect()->route('tournaments.index')->with('success', 'Turnamen berhasil ditambahkan.');
    }

    /** Detail turnamen beserta tim peserta, diurutkan dari peringkat terbaik. */
    public function show(Tournament $tournament): View
    {
        $peserta = $tournament->teams()->with('manager')->orderBy('name')->get()
            ->sortBy(fn (Team $team) => $team->pivot->final_rank ?? PHP_INT_MAX);

        $tim_tersedia = Team::whereNotIn('id', $peserta->modelKeys())->orderBy('name')->get();

        return view('tournaments.show', compact('tournament', 'peserta', 'tim_tersedia'));
    }

    public function edit(Tournament $tournament): View
    {
        return view('tournaments.edit', compact('tournament'));
    }

    public function update(Request $request, Tournament $tournament): RedirectResponse
    {
        $tournament->update($request->validate($this->aturan(), $this->pesan));

        return redirect()->route('tournaments.index')->with('success', 'Turnamen berhasil diubah.');
    }

    public function destroy(Tournament $tournament): RedirectResponse
    {
        if ($tournament->teams()->exists()) {
            return redirect()->route('tournaments.index')
                ->with('error', 'Turnamen tidak bisa dihapus karena sudah memiliki peserta.');
        }

        $tournament->delete();

        return redirect()->route('tournaments.index')->with('success', 'Turnamen berhasil dihapus.');
    }

    /** @return array<string, list<mixed>> */
    private function aturan(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'registration_fee' => ['required', 'integer', 'between:0,100000000'],
            'status' => ['required', Rule::in(array_keys(Tournament::STATUS))],
        ];
    }
}
