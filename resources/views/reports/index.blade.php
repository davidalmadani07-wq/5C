@extends('layouts.app')

@section('judul', 'Laporan Booking')

@section('content')
    <div class="card mb-4">
        <form action="{{ route('reports.bookings') }}" method="GET" novalidate>
            <div class="card-body">
                <div class="mb-3">
                    <label for="dari" class="form-label">Dari tanggal</label>
                    <input type="date" id="dari" name="dari" class="form-control @error('dari') is-invalid @enderror"
                        value="{{ old('dari', today()->startOfMonth()->format('Y-m-d')) }}">
                    @error('dari')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="sampai" class="form-label">Sampai tanggal</label>
                    <input type="date" id="sampai" name="sampai" class="form-control @error('sampai') is-invalid @enderror"
                        value="{{ old('sampai', today()->endOfMonth()->format('Y-m-d')) }}">
                    @error('sampai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Booking::STATUS as $kode => $label)
                            <option value="{{ $kode }}" @selected(old('status') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Cetak PDF
                </button>
            </div>
        </form>
    </div>
@endsection
