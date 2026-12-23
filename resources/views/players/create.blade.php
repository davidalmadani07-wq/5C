@extends('layouts.app')

@section('judul', 'Tambah Pemain')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('players.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('players.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('players.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
