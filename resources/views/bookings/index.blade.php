@extends('layouts.app')

@section('judul', 'Booking')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('bookings.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari pemesan atau lapangan" aria-label="Cari pemesan atau lapangan" size="28">
                <select name="status" class="form-select form-select-sm w-auto" aria-label="Semua status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Booking::STATUS as $kode => $label)
                        <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '' || $status !== '')
                    <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('bookings.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Booking
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Pemesan</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_booking as $booking)
                        <tr>
                            <td>{{ $semua_booking->firstItem() + $loop->index }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>
                                {{ $booking->field->name }}
                                <div class="small text-secondary">{{ $booking->field->venue->name }}</div>
                            </td>
                            <td>{{ $booking->booking_date->translatedFormat('d M Y') }}</td>
                            <td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                            <td>Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ ['pending' => 'warning', 'confirmed' => 'primary', 'done' => 'success', 'cancelled' => 'secondary'][$booking->status] ?? 'secondary' }}">{{ \App\Models\Booking::STATUS[$booking->status] ?? $booking->status }}</span></td>
                            <td>
                                @if ($booking->latestPayment)
                                    <a href="{{ route('bookings.payments.show', $booking) }}" class="badge text-bg-{{ \App\Models\Payment::WARNA[$booking->latestPayment->status] ?? 'secondary' }}">{{ \App\Models\Payment::STATUS[$booking->latestPayment->status] ?? $booking->latestPayment->status }}</a>
                                @elseif (in_array($booking->status, ['pending', 'confirmed'], true) && $booking->user_id === auth()->id())
                                    <a href="{{ route('bookings.payments.show', $booking) }}" class="btn btn-sm btn-success">Bayar</a>
                                @else
                                    <span class="text-secondary">Belum ada</span>
                                @endif
                            </td>
                            <td>
                                @if (auth()->user()->isAdmin())
                                    @include('layouts.components.opsi', ['resource' => 'bookings', 'data' => $booking, 'nama' => 'booking '.$booking->user->name])
                                @elseif ($booking->status === 'pending')
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-secondary">Data booking tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_booking->links() }}
        </div>
    </div>
@endsection
