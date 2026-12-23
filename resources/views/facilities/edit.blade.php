@extends('layouts.app')

@section('judul', 'Ubah Fasilitas')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('facilities.update', $facility) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('facilities.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('facilities.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
