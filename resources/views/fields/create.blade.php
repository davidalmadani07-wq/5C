@extends('layouts.app')

@section('judul', 'Tambah Lapangan')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('fields.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('fields.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('fields.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
