<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    private array $aturan = [
        'name' => ['required', 'string', 'max:255'],
        'city' => ['required', 'string', 'max:255'],
        'address' => ['required', 'string', 'max:255'],
        'phone' => ['nullable', 'string', 'max:30'],
        'description' => ['nullable', 'string', 'max:1000'],
    ];

    private array $pesan = [
        'name.required' => 'Nama venue wajib diisi.',
        'city.required' => 'Kota wajib diisi.',
        'address.required' => 'Alamat wajib diisi.',
        'max' => 'Isian maksimal :max karakter.',
    ];

    public function index(Request $request)
    {
        $cari = $request->string('cari')->trim()->value();

        $semua_venue = Venue::withCount('fields')
            ->when($cari !== '', fn ($query) => $query->whereAny(['name', 'city', 'address'], 'like', "%{$cari}%"))
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('venues.index', compact('semua_venue', 'cari'));
    }

    public function create()
    {
        return view('venues.create');
    }

    public function store(Request $request)
    {
        Venue::create($request->validate($this->aturan, $this->pesan));

        return redirect()->route('venues.index')->with('success', 'Venue berhasil ditambahkan.');
    }

    public function edit(Venue $venue)
    {
        return view('venues.edit', compact('venue'));
    }

    public function update(Request $request, Venue $venue)
    {
        $venue->update($request->validate($this->aturan, $this->pesan));

        return redirect()->route('venues.index')->with('success', 'Venue berhasil diubah.');
    }

    public function destroy(Venue $venue)
    {
        if ($venue->fields()->exists()) {
            return redirect()->route('venues.index')
                ->with('error', 'Venue tidak bisa dihapus karena masih memiliki lapangan.');
        }

        $venue->delete();

        return redirect()->route('venues.index')->with('success', 'Venue berhasil dihapus.');
    }
}
