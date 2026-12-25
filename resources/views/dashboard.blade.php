@extends('layouts.app')

@section('judul', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <p class="mb-0 me-auto">Selamat datang, {{ auth()->user()->name }}.</p>
        <a href="{{ route('schedule.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> Lihat Jadwal
        </a>
        <a href="{{ route('bookings.create') }}" class="btn btn-sm btn-success">
            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Booking
        </a>
    </div>
    @if (($pembayaran_menunggu ?? 0) > 0)
        <div class="alert alert-warning" role="alert">
            {{ $pembayaran_menunggu }} pembayaran menunggu diperiksa.
            <a href="{{ route('payments.index', ['status' => 'pending']) }}" class="alert-link">Periksa sekarang</a>
        </div>
    @endif
    <div class="row">
        @foreach ($kotak as [$nama, $jumlah, $route, $warna])
            <div class="col-6 col-lg-4">
                <div class="small-box text-bg-{{ $warna }}">
                    <div class="inner">
                        <h3>{{ $jumlah }}</h3>
                        <p>{{ $nama }}</p>
                    </div>
                    <a href="{{ route($route) }}" class="small-box-footer text-reset">
                        Lihat data <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    @isset($per_bulan)
        @include('dashboard-charts')
    @endisset
    <div class="card mb-4">
        <div class="card-header">
            <h2 class="card-title">Booking Terdekat</h2>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Lapangan</th>
                        <th>Pemesan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($booking_terdekat as $booking)
                        <tr>
                            <td>{{ $booking->booking_date->translatedFormat('d M Y') }}</td>
                            <td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                            <td>{{ $booking->field->name }} - {{ $booking->field->venue->name }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td><span class="badge text-bg-{{ ['pending' => 'warning', 'confirmed' => 'primary', 'done' => 'success', 'cancelled' => 'secondary'][$booking->status] ?? 'secondary' }}">{{ \App\Models\Booking::STATUS[$booking->status] ?? $booking->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary">Belum ada booking yang akan datang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
