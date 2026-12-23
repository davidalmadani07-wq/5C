@extends('layouts.app')

@section('judul', 'Tambah Booking')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('bookings.store') }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @include('bookings.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
