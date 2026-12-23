@extends('layouts.app')

@section('judul', 'Lapangan')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('fields.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama atau jenis" aria-label="Cari nama atau jenis" size="28">
                <select name="venue_id" class="form-select form-select-sm w-auto" aria-label="Semua venue">
                    <option value="">Semua venue</option>
                    @foreach ($semua_venue as $venue)
                        <option value="{{ $venue->id }}" @selected($venue_id === $venue->id)>{{ $venue->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '' || $venue_id)
                    <a href="{{ route('fields.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('fields.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Lapangan
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama</th>
                        <th>Venue</th>
                        <th>Jenis</th>
                        <th>Harga/Jam</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_lapangan as $field)
                        <tr>
                            <td>{{ $semua_lapangan->firstItem() + $loop->index }}</td>
                            <td>{{ $field->name }}</td>
                            <td>{{ $field->venue->name }}</td>
                            <td>{{ \App\Models\Field::TYPE[$field->type] ?? $field->type }}</td>
                            <td>Rp{{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                            <td>{{ $field->facilities->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>
                                @if ($field->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                @include('layouts.components.opsi', ['resource' => 'fields', 'data' => $field, 'nama' => $field->name])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary">Data lapangan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_lapangan->links() }}
        </div>
    </div>
@endsection
