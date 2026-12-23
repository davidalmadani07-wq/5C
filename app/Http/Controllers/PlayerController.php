<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlayerController extends Controller
{
    /** @var array<string, string> */
    private array $pesan = [
        'team_id.required' => 'Tim wajib dipilih.',
        'team_id.*' => 'Tim tidak ditemukan.',
        'name.required' => 'Nama pemain wajib diisi.',
        'name.max' => 'Nama pemain maksimal 255 karakter.',
        'jersey_number.required' => 'Nomor punggung wajib diisi.',
        'jersey_number.integer' => 'Nomor punggung harus berupa angka.',
        'jersey_number.between' => 'Nomor punggung harus antara 1 dan 99.',
        'jersey_number.unique' => 'Nomor punggung sudah dipakai di tim ini.',
        'position.required' => 'Posisi wajib dipilih.',
        'position.in' => 'Posisi tidak valid.',
    ];

    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();
        $team_id = $request->integer('team_id');

        $semua_pemain = Player::with('team')
            ->when($cari !== '', fn ($query) => $query->where('name', 'like', "%{$cari}%"))
            ->when($team_id, fn ($query) => $query->where('team_id', $team_id))
            ->orderBy('team_id')
            ->orderBy('jersey_number')
            ->paginate(5)
            ->withQueryString();

        $semua_tim = Team::orderBy('name')->get();

        return view('players.index', compact('semua_pemain', 'semua_tim', 'cari', 'team_id'));
    }

    public function create(): View
    {
        return view('players.create', ['semua_tim' => Team::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Player::create($request->validate($this->aturan($request), $this->pesan));

        return redirect()->route('players.index')->with('success', 'Pemain berhasil ditambahkan.');
    }

    public function edit(Player $player): View
    {
        return view('players.edit', ['player' => $player, 'semua_tim' => Team::orderBy('name')->get()]);
    }

    public function update(Request $request, Player $player): RedirectResponse
    {
        $player->update($request->validate($this->aturan($request, $player), $this->pesan));

        return redirect()->route('players.index')->with('success', 'Pemain berhasil diubah.');
    }

    public function destroy(Player $player): RedirectResponse
    {
        $player->delete();

        return redirect()->route('players.index')->with('success', 'Pemain berhasil dihapus.');
    }

    /**
     * Nomor punggung hanya harus unik di dalam satu tim.
     *
     * @return array<string, list<mixed>>
     */
    private function aturan(Request $request, ?Player $player = null): array
    {
        return [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'name' => ['required', 'string', 'max:255'],
            'jersey_number' => [
                'required', 'integer', 'between:1,99',
                Rule::unique('players')->where('team_id', $request->integer('team_id'))->ignore($player),
            ],
            'position' => ['required', Rule::in(array_keys(Player::POSITION))],
        ];
    }
}
