<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /** @var array<string, string> */
    private array $pesan = [
        'name.required' => 'Nama wajib diisi.',
        'name.max' => 'Nama maksimal 255 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.max' => 'Email maksimal 255 karakter.',
        'email.unique' => 'Email sudah dipakai pengguna lain.',
        'level.required' => 'Level wajib dipilih.',
        'level.in' => 'Level tidak valid.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.max' => 'Password maksimal 72 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak sama.',
    ];

    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();
        $level = $request->string('level')->value();

        $semua_user = User::query()
            ->when($cari !== '', fn ($query) => $query->whereAny(['name', 'email'], 'like', "%{$cari}%"))
            ->when($level !== '', fn ($query) => $query->where('level', $level))
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('users.index', compact('semua_user', 'cari', 'level'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($request->validate($this->aturan(), $this->pesan));

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate($this->aturan($user), $this->pesan);

        if ($user->is($request->user()) && $data['level'] !== 'admin') {
            return back()->withErrors(['level' => 'Anda tidak bisa menurunkan level akun sendiri.'])->withInput($request->except('password', 'password_confirmation'));
        }

        // Password kosong berarti password lama tetap dipakai.
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diubah.');
    }

    /** Booking dan tim ikut terhapus (cascade), jadi pengguna yang memilikinya dilindungi. */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        if ($user->bookings()->exists() || $user->teams()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'Pengguna tidak bisa dihapus karena masih memiliki booking atau tim.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    /** @return array<string, list<mixed>> */
    private function aturan(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'level' => ['required', Rule::in(array_keys(User::LEVEL))],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'confirmed'],
        ];
    }
}
