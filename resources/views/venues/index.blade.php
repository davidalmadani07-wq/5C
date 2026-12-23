@extends('layouts.app')

@section('judul', 'Venue')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('venues.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama, kota, atau alamat" aria-label="Cari nama, kota, atau alamat" size="28">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '')
                    <a href="{{ route('venues.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('venues.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Venue
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama</th>
                        <th>Kota</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Lapangan</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_venue as $venue)
                        <tr>
                            <td>{{ $semua_venue->firstItem() + $loop->index }}</td>
                            <td>{{ $venue->name }}</td>
                            <td>{{ $venue->city }}</td>
                            <td>{{ $venue->address }}</td>
                            <td>{{ $venue->phone ?? '-' }}</td>
                            <td>{{ $venue->fields_count }}</td>
                            <td>
                                @include('layouts.components.opsi', ['resource' => 'venues', 'data' => $venue, 'nama' => $venue->name])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary">Data venue tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_venue->links() }}
        </div>
    </div>
@endsection
