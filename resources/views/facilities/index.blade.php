@extends('layouts.app')

@section('judul', 'Fasilitas')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('facilities.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama fasilitas" aria-label="Cari nama fasilitas" size="28">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '')
                    <a href="{{ route('facilities.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('facilities.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Fasilitas
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama</th>
                        <th>Dipakai di</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_fasilitas as $facility)
                        <tr>
                            <td>{{ $semua_fasilitas->firstItem() + $loop->index }}</td>
                            <td>{{ $facility->name }}</td>
                            <td>{{ $facility->fields_count }} lapangan</td>
                            <td>
                                @include('layouts.components.opsi', ['resource' => 'facilities', 'data' => $facility, 'nama' => $facility->name])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary">Data fasilitas tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_fasilitas->links() }}
        </div>
    </div>
@endsection
