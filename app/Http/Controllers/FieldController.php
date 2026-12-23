<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Field;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class FieldController extends Controller
{
    private function aturan(): array
    {
        return [
            'venue_id' => ['required', 'integer', 'exists:venues,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Field::TYPE))],
            'price_per_hour' => ['required', 'integer', 'between:1000,10000000'],
            'is_active' => ['required', 'boolean'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
        ];
    }

    private array $pesan = [
        'venue_id.required' => 'Venue wajib dipilih.',
        'venue_id.*' => 'Venue tidak ditemukan.',
        'name.required' => 'Nama lapangan wajib diisi.',
        'name.max' => 'Nama lapangan maksimal 255 karakter.',
        'type.required' => 'Jenis wajib dipilih.',
        'type.in' => 'Jenis tidak valid.',
        'price_per_hour.required' => 'Harga per jam wajib diisi.',
        'price_per_hour.integer' => 'Harga per jam harus berupa angka bulat.',
        'price_per_hour.between' => 'Harga per jam harus antara Rp1.000 dan Rp10.000.000.',
        'is_active.required' => 'Status wajib dipilih.',
        'is_active.boolean' => 'Status tidak valid.',
        'facilities.*' => 'Fasilitas tidak valid.',
        'facilities.*.*' => 'Fasilitas tidak valid.',
    ];

    public function index(Request $request)
    {
        $cari = $request->string('cari')->trim()->value();
        $venue_id = $request->integer('venue_id');

        $semua_lapangan = Field::with(['venue', 'facilities'])
            ->when($cari !== '', fn ($query) => $query->whereAny(['name', 'type'], 'like', "%{$cari}%"))
            ->when($venue_id, fn ($query) => $query->where('venue_id', $venue_id))
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        $semua_venue = Venue::orderBy('name')->get();

        return view('fields.index', compact('semua_lapangan', 'semua_venue', 'cari', 'venue_id'));
    }

    public function create()
    {
        return view('fields.create', $this->pilihan());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan);

        $field = Field::create(Arr::except($data, 'facilities'));
        $field->facilities()->sync($data['facilities'] ?? []);

        return redirect()->route('fields.index')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Field $field)
    {
        return view('fields.edit', ['field' => $field, ...$this->pilihan()]);
    }

    public function update(Request $request, Field $field)
    {
        $data = $request->validate($this->aturan(), $this->pesan);

        $field->update(Arr::except($data, 'facilities'));
        // sync() menyamakan isi tabel pivot dengan fasilitas yang dicentang.
        $field->facilities()->sync($data['facilities'] ?? []);

        return redirect()->route('fields.index')->with('success', 'Lapangan berhasil diubah.');
    }

    public function destroy(Field $field)
    {
        if ($field->bookings()->exists()) {
            return redirect()->route('fields.index')
                ->with('error', 'Lapangan tidak bisa dihapus karena sudah memiliki booking. Ubah statusnya menjadi nonaktif.');
        }

        $field->delete();

        return redirect()->route('fields.index')->with('success', 'Lapangan berhasil dihapus.');
    }

    /** Data untuk combobox venue dan checkbox fasilitas pada form. */
    private function pilihan(): array
    {
        return [
            'semua_venue' => Venue::orderBy('name')->get(),
            'semua_fasilitas' => Facility::orderBy('name')->get(),
        ];
    }
}
