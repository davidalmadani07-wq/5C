@extends('layouts.app')

@section('judul', 'Tambah Venue')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('venues.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('venues.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('venues.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
