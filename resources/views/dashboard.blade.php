@extends('layouts.app')

@section('judul', 'Dashboard')

@section('content')
    <div class="row">
        @foreach ([
            ['Booking', $jumlah_booking, 'bookings.index', 'primary'],
            ['Venue', $jumlah_venue, 'venues.index', 'success'],
            ['Lapangan', $jumlah_lapangan, 'fields.index', 'danger'],
            ['Fasilitas', $jumlah_fasilitas, 'facilities.index', 'secondary'],
            ['Tim', $jumlah_tim, 'teams.index', 'info'],
            ['Turnamen', $jumlah_turnamen, 'tournaments.index', 'warning'],
        ] as [$nama, $jumlah, $route, $warna])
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
