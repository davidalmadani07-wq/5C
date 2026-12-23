@extends('layouts.app')

@section('judul', 'Tambah Fasilitas')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('facilities.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('facilities.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('facilities.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
