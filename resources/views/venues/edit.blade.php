@extends('layouts.app')

@section('judul', 'Ubah Venue')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('venues.update', $venue) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('venues.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('venues.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
