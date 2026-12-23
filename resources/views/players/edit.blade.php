@extends('layouts.app')

@section('judul', 'Ubah Pemain')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('players.update', $player) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('players.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('players.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
