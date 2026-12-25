@extends('layouts.app')

@section('judul', 'Tim Saya')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <form action="{{ route('my-teams.store') }}" method="POST" class="d-flex flex-wrap gap-2" novalidate>
                @csrf
                <div>
                    <input type="text" name="name" value="{{ old('name') }}" aria-label="Nama tim baru" placeholder="Nama tim baru"
                        class="form-control form-control-sm @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div><button type="submit" class="btn btn-sm btn-success">Buat Tim</button></div>
            </form>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Pemain</th>
                        <th>Turnamen</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_tim as $team)
                        <tr>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->players_count }} pemain</td>
                            <td>{{ $team->tournaments_count }} turnamen</td>
                            <td><a href="{{ route('my-teams.show', $team) }}" class="btn btn-sm btn-primary">Kelola</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary">Anda belum punya tim. Buat tim untuk ikut turnamen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
