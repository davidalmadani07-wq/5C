@extends('layouts.app')

@section('judul', 'Pemain')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('players.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama pemain" aria-label="Cari nama pemain" size="28">
                <select name="team_id" class="form-select form-select-sm w-auto" aria-label="Semua tim">
                    <option value="">Semua tim</option>
                    @foreach ($semua_tim as $team)
                        <option value="{{ $team->id }}" @selected($team_id === $team->id)>{{ $team->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '' || $team_id)
                    <a href="{{ route('players.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('players.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Pemain
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>No. Punggung</th>
                        <th>Nama</th>
                        <th>Tim</th>
                        <th>Posisi</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_pemain as $player)
                        <tr>
                            <td>{{ $semua_pemain->firstItem() + $loop->index }}</td>
                            <td>{{ $player->jersey_number }}</td>
                            <td>{{ $player->name }}</td>
                            <td>{{ $player->team->name }}</td>
                            <td>{{ \App\Models\Player::POSITION[$player->position] ?? '-' }}</td>
                            <td>
                                @include('layouts.components.opsi', ['resource' => 'players', 'data' => $player, 'nama' => $player->name])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary">Data pemain tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_pemain->links() }}
        </div>
    </div>
@endsection
