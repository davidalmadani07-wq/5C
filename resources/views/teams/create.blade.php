@extends('layouts.app')

@section('judul', 'Tambah Tim')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('teams.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('teams.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('teams.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
