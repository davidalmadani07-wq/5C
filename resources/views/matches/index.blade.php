@extends('layouts.app')

@section('judul', 'Pertandingan '.$tournament->name)

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="badge text-bg-{{ ['open' => 'success', 'ongoing' => 'primary', 'finished' => 'secondary'][$tournament->status] ?? 'secondary' }}">{{ \App\Models\Tournament::STATUS[$tournament->status] ?? $tournament->status }}</span>
        <span class="me-auto">{{ $tournament->start_date->translatedFormat('d M Y') }} - {{ $tournament->end_date->translatedFormat('d M Y') }}</span>
        @if ($semua_pertandingan->isNotEmpty() && $tournament->status !== 'finished')
            @if ($semua_pertandingan->every->sudahDimainkan())
                <form action="{{ route('tournaments.finish', $tournament) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">Selesaikan Turnamen</button>
                </form>
            @elseif ($semua_pertandingan->every(fn ($match) => ! $match->sudahDimainkan()))
                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modal-hapus-jadwal">Hapus Jadwal</button>
                @include('layouts.components.modal-hapus', [
                    'id' => 'jadwal',
                    'nama' => 'semua jadwal pertandingan',
                    'url' => route('tournaments.matches.destroy', $tournament),
                ])
            @endif
        @endif
        <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-sm btn-secondary">Kembali</a>
    </div>
    @if ($semua_pertandingan->isEmpty())
        <div class="card mb-4">
            <div class="card-body">
                <p>Jadwal belum dibuat. Setiap tim yang diterima akan bertemu satu kali, dan pendaftaran ditutup setelah jadwal dibuat.</p>
                <form action="{{ route('tournaments.matches.store', $tournament) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">Buat Jadwal</button>
                </form>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-xl-7">
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="card-title">Jadwal dan Skor</h2>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach ($semua_pertandingan->groupBy('round') as $round => $pertandingan)
                            <li class="list-group-item bg-body-tertiary fw-bold">Babak {{ $round }}</li>
                            @foreach ($pertandingan as $match)
                                <li class="list-group-item">
                                    <form action="{{ route('tournaments.matches.update', [$tournament, $match]) }}" method="POST"
                                        class="d-flex flex-wrap align-items-center gap-2" novalidate>
                                        @csrf
                                        @method('PUT')
                                        <fieldset class="border-0 p-0 m-0" @disabled($tournament->status === 'finished')>
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <input type="date" name="match_date" value="{{ $match->match_date->format('Y-m-d') }}"
                                                    min="{{ $tournament->start_date->format('Y-m-d') }}" max="{{ $tournament->end_date->format('Y-m-d') }}"
                                                    class="form-control form-control-sm w-auto" aria-label="Tanggal {{ $match->homeTeam->name }} lawan {{ $match->awayTeam->name }}">
                                                <span>{{ $match->homeTeam->name }}</span>
                                                <input type="number" name="home_score" min="0" max="99" value="{{ $match->home_score }}"
                                                    class="form-control form-control-sm" style="width: 4rem" aria-label="Skor {{ $match->homeTeam->name }}">
                                                <span>-</span>
                                                <input type="number" name="away_score" min="0" max="99" value="{{ $match->away_score }}"
                                                    class="form-control form-control-sm" style="width: 4rem" aria-label="Skor {{ $match->awayTeam->name }}">
                                                <span>{{ $match->awayTeam->name }}</span>
                                                @if ($tournament->status !== 'finished')
                                                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                                @endif
                                            </div>
                                        </fieldset>
                                    </form>
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-xl-5">
                @include('matches.klasemen')
            </div>
        </div>
    @endif
@endsection
