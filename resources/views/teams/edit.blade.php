@extends('layouts.app')

@section('judul', 'Ubah Tim')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('teams.update', $team) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('teams.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('teams.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
