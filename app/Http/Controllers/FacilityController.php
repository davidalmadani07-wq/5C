<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    private function aturan(?Facility $facility = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:facilities,name,'.$facility?->id],
        ];
    }

    private array $pesan = [
        'name.required' => 'Nama fasilitas wajib diisi.',
        'name.max' => 'Nama fasilitas maksimal 100 karakter.',
        'name.unique' => 'Nama fasilitas sudah terdaftar.',
    ];

    public function index(Request $request)
    {
        $cari = $request->string('cari')->trim()->value();

        $semua_fasilitas = Facility::withCount('fields')
            ->when($cari !== '', fn ($query) => $query->where('name', 'like', "%{$cari}%"))
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('facilities.index', compact('semua_fasilitas', 'cari'));
    }

    public function create()
    {
        return view('facilities.create');
    }

    public function store(Request $request)
    {
        Facility::create($request->validate($this->aturan(), $this->pesan));

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        return view('facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $facility->update($request->validate($this->aturan($facility), $this->pesan));

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil diubah.');
    }

    public function destroy(Facility $facility)
    {
        // Baris di tabel pivot facility_field ikut terhapus (cascade).
        $facility->delete();

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
