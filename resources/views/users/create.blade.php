@extends('layouts.app')

@section('judul', 'Tambah Pengguna')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('users.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('users.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
