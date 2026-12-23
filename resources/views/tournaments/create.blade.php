@extends('layouts.app')

@section('judul', 'Tambah Turnamen')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('tournaments.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('tournaments.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('tournaments.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
