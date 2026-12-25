@extends('layouts.app')

@section('judul', 'Pembayaran Booking')

@section('content')
    @if ($errors->hasAny(['status', 'note']))
        <div class="alert alert-danger" role="alert">{{ $errors->first('status') ?: $errors->first('note') }}</div>
    @endif
    <div class="row">
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">Detail Booking</h2>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-4">Pemesan</dt>
                        <dd class="col-8">{{ $booking->user->name }}</dd>
                        <dt class="col-4">Lapangan</dt>
                        <dd class="col-8">{{ $booking->field->name }}, {{ $booking->field->venue->name }}</dd>
                        <dt class="col-4">Jadwal</dt>
                        <dd class="col-8">{{ $booking->booking_date->translatedFormat('d M Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</dd>
                        <dt class="col-4">Status</dt>
                        <dd class="col-8">{{ \App\Models\Booking::STATUS[$booking->status] ?? $booking->status }}</dd>
                        <dt class="col-4">Total</dt>
                        <dd class="col-8 fw-bold mb-0">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            @if ($booking->user_id === auth()->id() && $booking->bisaDibayar())
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="card-title">Kirim Bukti Transfer</h2>
                    </div>
                    <form action="{{ route('bookings.payments.store', $booking) }}" method="POST" enctype="multipart/form-data" novalidate>
                        <div class="card-body">
                            @csrf
                            <p>
                                Transfer <strong>Rp{{ number_format($booking->total_price, 0, ',', '.') }}</strong> ke
                                {{ config('payment.bank') }} <strong>{{ config('payment.account_number') }}</strong>
                                a.n. {{ config('payment.account_name') }}.
                            </p>
                            <label for="proof" class="form-label">Bukti transfer</label>
                            <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.pdf"
                                class="form-control @error('proof') is-invalid @enderror">
                            @error('proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">JPG, PNG, atau PDF. Maksimal 2 MB.</div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Kirim Bukti</button>
                        </div>
                    </form>
                </div>
            @endif
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">Riwayat Pembayaran</h2>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($booking->payments as $payment)
                        <li class="list-group-item">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge text-bg-{{ \App\Models\Payment::WARNA[$payment->status] ?? 'secondary' }}">{{ \App\Models\Payment::STATUS[$payment->status] ?? $payment->status }}</span>
                                <span>Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
                                <span class="text-secondary me-auto">{{ $payment->created_at->translatedFormat('d M Y H:i') }}</span>
                                <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat Bukti</a>
                            </div>
                            @if ($payment->note)
                                <p class="mt-2 mb-0">Alasan: {{ $payment->note }}</p>
                            @endif
                            @if ($payment->verified_at)
                                <p class="small text-secondary mt-2 mb-0">Diperiksa {{ $payment->verified_at->translatedFormat('d M Y H:i') }}@if (auth()->user()->isAdmin()) oleh {{ $payment->verifier->name ?? 'admin yang sudah dihapus' }}@endif</p>
                            @elseif (auth()->user()->isAdmin())
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <form action="{{ route('payments.update', $payment) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="status" value="approved" class="btn btn-sm btn-success">Terima</button>
                                    </form>
                                    <form action="{{ route('payments.update', $payment) }}" method="POST" class="d-flex gap-2 flex-fill">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="note" value="{{ old('note') }}" maxlength="255"
                                            class="form-control form-control-sm" placeholder="Alasan penolakan" aria-label="Alasan penolakan">
                                        <button type="submit" name="status" value="rejected" class="btn btn-sm btn-outline-danger">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item text-secondary">Belum ada pembayaran.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
