@extends('layouts.app')

@section('judul', $team->name)

@section('content')
    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap gap-2">
            <form action="{{ route('my-teams.update', $team) }}" method="POST" class="d-flex flex-wrap gap-2 me-auto" novalidate>
                @csrf
                @method('PUT')
                <div>
                    <input type="text" name="name" value="{{ $errors->has('name') ? old('name') : $team->name }}" aria-label="Nama tim"
                        class="form-control form-control-sm @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div><button type="submit" class="btn btn-sm btn-primary">Ubah Nama</button></div>
            </form>
            <div>
                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modal-hapus-tim">Hapus Tim</button>
                <a href="{{ route('my-teams.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
            @include('layouts.components.modal-hapus', [
                'id' => 'tim',
                'nama' => $team->name.' beserta '.$semua_pemain->count().' pemainnya',
                'url' => route('my-teams.destroy', $team),
            ])
        </div>
    </div>
    <div class="row">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">Pemain ({{ $semua_pemain->count() }})</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('my-teams.players.store', $team) }}" method="POST" class="d-flex flex-wrap gap-2 mb-3" novalidate>
                        @csrf
                        <input type="number" name="jersey_number" min="1" max="99" value="{{ $errors->pemain->any() ? old('jersey_number') : '' }}"
                            class="form-control form-control-sm" style="width: 5rem" placeholder="No." aria-label="Nomor punggung">
                        <input type="text" name="name" value="{{ $errors->pemain->any() ? old('name') : '' }}"
                            class="form-control form-control-sm w-auto" placeholder="Nama pemain" aria-label="Nama pemain">
                        <select name="position" class="form-select form-select-sm w-auto" aria-label="Posisi">
                            <option value="">Posisi</option>
                            @foreach (\App\Models\Player::POSITION as $kode => $label)
                                <option value="{{ $kode }}" @selected($errors->pemain->any() && old('position') === $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-success">Tambah Pemain</button>
                    </form>
                    @if ($errors->pemain->any())
                        <div class="alert alert-danger" role="alert">{{ $errors->pemain->first() }}</div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama</th>
                                    <th>Posisi</th>
                                    <th style="width: 40px">Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($semua_pemain as $player)
                                    <tr>
                                        <td>{{ $player->jersey_number }}</td>
                                        <td>{{ $player->name }}</td>
                                        <td>{{ \App\Models\Player::POSITION[$player->position] ?? $player->position }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                data-bs-target="#modal-hapus-{{ $player->id }}" aria-label="Hapus {{ $player->name }}">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                            @include('layouts.components.modal-hapus', [
                                                'id' => $player->id,
                                                'nama' => $player->name,
                                                'url' => route('my-teams.players.destroy', [$team, $player]),
                                            ])
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary">Belum ada pemain.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">Turnamen</h2>
                </div>
                <div class="card-body">
                    @if ($semua_pemain->count() < \App\Models\Team::MIN_PEMAIN)
                        <p class="text-secondary mb-0">Tambahkan {{ \App\Models\Team::MIN_PEMAIN - $semua_pemain->count() }} pemain lagi untuk bisa mendaftar turnamen.</p>
                    @elseif ($turnamen_tersedia->isEmpty())
                        <p class="text-secondary mb-0">Tidak ada pendaftaran turnamen lain yang dibuka.</p>
                    @else
                        <form action="{{ route('my-teams.tournaments.store', $team) }}" method="POST" class="d-flex flex-wrap gap-2" novalidate>
                            @csrf
                            <select name="tournament_id" class="form-select form-select-sm w-auto mw-100" aria-label="Turnamen">
                                <option value="">Pilih turnamen</option>
                                @foreach ($turnamen_tersedia as $tournament)
                                    <option value="{{ $tournament->id }}">{{ $tournament->name }}, {{ $tournament->start_date->translatedFormat('d M Y') }} (Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-success">Daftar</button>
                        </form>
                    @endif
                    @if ($errors->turnamen->any())
                        <div class="alert alert-danger mt-3 mb-0" role="alert">{{ $errors->turnamen->first() }}</div>
                    @endif
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($semua_turnamen as $tournament)
                        <li class="list-group-item d-flex flex-wrap align-items-center gap-2">
                            <span class="me-auto">
                                {{ $tournament->name }}
                                <span class="d-block small text-secondary">{{ $tournament->start_date->translatedFormat('d M Y') }} - {{ $tournament->end_date->translatedFormat('d M Y') }}</span>
                            </span>
                            @if ($tournament->pivot->final_rank)
                                <span class="badge text-bg-primary">Peringkat {{ $tournament->pivot->final_rank }}</span>
                            @endif
                            <span class="badge text-bg-{{ ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$tournament->pivot->status] ?? 'secondary' }}">{{ \App\Models\Tournament::REGISTRATION_STATUS[$tournament->pivot->status] ?? $tournament->pivot->status }}</span>
                            @if ($tournament->pivot->status === 'pending')
                                <form action="{{ route('my-teams.tournaments.destroy', [$team, $tournament]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
