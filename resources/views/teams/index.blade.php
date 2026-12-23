@extends('layouts.app')

@section('judul', 'Tim')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('teams.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama tim atau manajer" aria-label="Cari nama tim atau manajer" size="28">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '')
                    <a href="{{ route('teams.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('teams.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Tim
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama</th>
                        <th>Manajer</th>
                        <th>Pemain</th>
                        <th>Turnamen</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_tim as $team)
                        <tr>
                            <td>{{ $semua_tim->firstItem() + $loop->index }}</td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->manager->name }}</td>
                            <td><a href="{{ route('players.index', ['team_id' => $team->id]) }}">{{ $team->players_count }} pemain</a></td>
                            <td>{{ $team->tournaments_count }}</td>
                            <td>
                                @include('layouts.components.opsi', ['resource' => 'teams', 'data' => $team, 'nama' => $team->name.' beserta '.$team->players_count.' pemainnya'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary">Data tim tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_tim->links() }}
        </div>
    </div>
@endsection
