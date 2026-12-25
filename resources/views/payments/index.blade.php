@extends('layouts.app')

@section('judul', 'Pembayaran')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <form action="{{ route('payments.index') }}" method="GET" class="d-flex flex-wrap gap-2" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama pemesan" aria-label="Cari nama pemesan">
                <select name="status" class="form-select form-select-sm w-auto" aria-label="Status pembayaran">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Payment::STATUS as $kode => $label)
                        <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '' || $status !== '')
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Dikirim</th>
                        <th>Pemesan</th>
                        <th>Booking</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_pembayaran as $payment)
                        <tr>
                            <td>{{ $semua_pembayaran->firstItem() + $loop->index }}</td>
                            <td>{{ $payment->created_at->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ $payment->booking->user->name }}</td>
                            <td>
                                {{ $payment->booking->field->name }}
                                <div class="small text-secondary">{{ $payment->booking->booking_date->translatedFormat('d M Y') }}, {{ substr($payment->booking->start_time, 0, 5) }}</div>
                            </td>
                            <td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ \App\Models\Payment::WARNA[$payment->status] ?? 'secondary' }}">{{ \App\Models\Payment::STATUS[$payment->status] ?? $payment->status }}</span></td>
                            <td><a href="{{ route('bookings.payments.show', $payment->booking) }}" class="btn btn-sm btn-outline-primary">{{ $payment->status === 'pending' ? 'Periksa' : 'Lihat' }}</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary">Data pembayaran tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_pembayaran->links() }}
        </div>
    </div>
@endsection
