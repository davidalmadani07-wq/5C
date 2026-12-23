@extends('layouts.app')

@section('judul', 'Ubah Pengguna')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('users.update', $user) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('users.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
