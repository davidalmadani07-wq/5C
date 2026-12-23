@extends('layouts.app')

@section('judul', 'Ubah Turnamen')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('tournaments.update', $tournament) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('tournaments.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('tournaments.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
