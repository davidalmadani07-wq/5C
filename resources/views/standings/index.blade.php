@extends('layouts.app')

@section('judul', 'Klasemen Turnamen')

@section('content')
    @if ($tournament)
        <form action="{{ route('standings.index') }}" method="GET" class="d-flex flex-wrap gap-2 mb-3">
            <select name="tournament_id" class="form-select form-select-sm w-auto" aria-label="Turnamen">
                @foreach ($semua_turnamen as $pilihan)
                    <option value="{{ $pilihan->id }}" @selected($pilihan->is($tournament))>{{ $pilihan->name }} ({{ \App\Models\Tournament::STATUS[$pilihan->status] ?? $pilihan->status }})</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Tampilkan</button>
        </form>
        @if ($tournament->status === 'finished' && $klasemen->isNotEmpty())
            <div class="alert alert-success" role="alert">
                <i class="bi bi-trophy me-1" aria-hidden="true"></i> Juara: <strong>{{ $klasemen->first()['tim']->name }}</strong>
            </div>
        @endif
        <div class="row">
            <div class="col-xl-7">
                @include('matches.klasemen')
            </div>
            <div class="col-xl-5">
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="card-title">Pertandingan</h2>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach ($semua_pertandingan->groupBy('round') as $round => $pertandingan)
                            <li class="list-group-item bg-body-tertiary fw-bold">Babak {{ $round }}</li>
                            @foreach ($pertandingan as $match)
                                <li class="list-group-item">
                                    <div class="small text-secondary">{{ $match->match_date->translatedFormat('d M Y') }}</div>
                                    {{ $match->homeTeam->name }}
                                    <strong>{{ $match->sudahDimainkan() ? $match->home_score.' - '.$match->away_score : 'vs' }}</strong>
                                    {{ $match->awayTeam->name }}
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @else
        <div class="card mb-4">
            <div class="card-body text-secondary">Belum ada turnamen yang memiliki jadwal pertandingan.</div>
        </div>
    @endif
@endsection
