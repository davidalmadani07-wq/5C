@extends('layouts.app')

@section('judul', 'Turnamen')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('tournaments.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama turnamen" aria-label="Cari nama turnamen" size="28">
                <select name="status" class="form-select form-select-sm w-auto" aria-label="Semua status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Tournament::STATUS as $kode => $label)
                        <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '' || $status !== '')
                    <a href="{{ route('tournaments.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('tournaments.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Turnamen
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Biaya</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_turnamen as $tournament)
                        <tr>
                            <td>{{ $semua_turnamen->firstItem() + $loop->index }}</td>
                            <td><a href="{{ route('tournaments.show', $tournament) }}">{{ $tournament->name }}</a></td>
                            <td>{{ $tournament->start_date->translatedFormat('d M Y') }} - {{ $tournament->end_date->translatedFormat('d M Y') }}</td>
                            <td>Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}</td>
                            <td>{{ $tournament->teams_count }} tim</td>
                            <td><span class="badge text-bg-{{ ['open' => 'success', 'ongoing' => 'primary', 'finished' => 'secondary'][$tournament->status] ?? 'secondary' }}">{{ \App\Models\Tournament::STATUS[$tournament->status] ?? $tournament->status }}</span></td>
                            <td>
                                @include('layouts.components.opsi', ['resource' => 'tournaments', 'data' => $tournament, 'nama' => $tournament->name])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary">Data turnamen tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_turnamen->links() }}
        </div>
    </div>
@endsection
