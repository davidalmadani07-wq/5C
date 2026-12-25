@extends('layouts.app')

@section('judul', $tournament->name)

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center gap-3">
            <span class="badge text-bg-{{ ['open' => 'success', 'ongoing' => 'primary', 'finished' => 'secondary'][$tournament->status] ?? 'secondary' }}">{{ \App\Models\Tournament::STATUS[$tournament->status] ?? $tournament->status }}</span>
            <span>{{ $tournament->start_date->translatedFormat('d M Y') }} - {{ $tournament->end_date->translatedFormat('d M Y') }}</span>
            <span class="me-auto">Biaya Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}</span>
            <a href="{{ route('tournaments.matches.index', $tournament) }}" class="btn btn-sm btn-primary">Jadwal dan Skor</a>
            <a href="{{ route('tournaments.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h2 class="card-title me-auto">Peserta ({{ $peserta->count() }} tim)</h2>
            @if ($tournament->status === 'open')
                <form action="{{ route('tournaments.teams.store', $tournament) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <select name="team_id" class="form-select form-select-sm w-auto" aria-label="Tim yang didaftarkan">
                        <option value="">Pilih tim</option>
                        @foreach ($tim_tersedia as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-success">Daftarkan Tim</button>
                </form>
            @endif
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tim</th>
                        <th>Manajer</th>
                        <th>Terdaftar</th>
                        <th>Status dan Peringkat</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $team)
                        <tr>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->manager->name }}</td>
                            <td>{{ $team->pivot->registered_at ? \Illuminate\Support\Carbon::parse($team->pivot->registered_at)->translatedFormat('d M Y') : '-' }}</td>
                            <td>
                                <form action="{{ route('tournaments.teams.update', [$tournament, $team]) }}" method="POST"
                                    class="d-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm w-auto" aria-label="Status {{ $team->name }}">
                                        @foreach (\App\Models\Tournament::REGISTRATION_STATUS as $kode => $label)
                                            <option value="{{ $kode }}" @selected($team->pivot->status === $kode)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="final_rank" min="1" max="100" value="{{ $team->pivot->final_rank }}"
                                        class="form-control form-control-sm" style="width: 6rem" placeholder="Peringkat"
                                        aria-label="Peringkat {{ $team->name }}">
                                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#modal-hapus-{{ $team->id }}" aria-label="Keluarkan {{ $team->name }}">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                                @include('layouts.components.modal-hapus', [
                                    'id' => $team->id,
                                    'nama' => 'pendaftaran '.$team->name,
                                    'url' => route('tournaments.teams.destroy', [$tournament, $team]),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary">Belum ada tim yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
