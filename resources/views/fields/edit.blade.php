@extends('layouts.app')

@section('judul', 'Ubah Lapangan')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('fields.update', $field) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('fields.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('fields.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
