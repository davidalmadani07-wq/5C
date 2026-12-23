@extends('layouts.app')

@section('judul', 'Ubah Booking')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('bookings.update', $booking) }}" method="POST" novalidate>
            <div class="card-body">
                @csrf
                @method('PUT')
                @include('bookings.form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
