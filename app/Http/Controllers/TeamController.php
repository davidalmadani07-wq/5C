<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    /** @var array<string, list<string>> */
    private array $aturan = [
        'user_id' => ['required', 'integer', 'exists:users,id'],
        'name' => ['required', 'string', 'max:255'],
    ];

    /** @var array<string, string> */
    private array $pesan = [
        'user_id.required' => 'Manajer wajib dipilih.',
        'user_id.*' => 'Manajer tidak ditemukan.',
        'name.required' => 'Nama tim wajib diisi.',
        'name.max' => 'Nama tim maksimal 255 karakter.',
    ];

    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();

        $semua_tim = Team::with('manager')
            ->withCount(['players', 'tournaments'])
            ->when($cari !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$cari}%")
                ->orWhereHas('manager', fn ($manager) => $manager->where('name', 'like', "%{$cari}%"))))
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('teams.index', compact('semua_tim', 'cari'));
    }

    public function create(): View
    {
        return view('teams.create', ['semua_user' => User::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Team::create($request->validate($this->aturan, $this->pesan));

        return redirect()->route('teams.index')->with('success', 'Tim berhasil ditambahkan.');
    }

    public function edit(Team $team): View
    {
        return view('teams.edit', ['team' => $team, 'semua_user' => User::orderBy('name')->get()]);
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $team->update($request->validate($this->aturan, $this->pesan));

        return redirect()->route('teams.index')->with('success', 'Tim berhasil diubah.');
    }

    /** Pemain tim ikut terhapus (cascade), jadi tim yang terdaftar di turnamen dilindungi. */
    public function destroy(Team $team): RedirectResponse
    {
        if ($team->tournaments()->exists()) {
            return redirect()->route('teams.index')
                ->with('error', 'Tim tidak bisa dihapus karena terdaftar di turnamen.');
        }

        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Tim berhasil dihapus.');
    }
}
