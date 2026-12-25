<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    /** Daftar semua pembayaran untuk admin. Yang belum diperiksa tampil lebih dulu. */
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();
        $status = $request->string('status')->value();

        $semua_pembayaran = Payment::with(['booking.user', 'booking.field.venue'])
            ->when($cari !== '', fn ($query) => $query->whereHas('booking.user', fn ($user) => $user->where('name', 'like', "%{$cari}%")))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        return view('payments.index', compact('semua_pembayaran', 'cari', 'status'));
    }

    /** Halaman pembayaran satu booking, untuk pemilik booking dan admin. */
    public function show(Request $request, Booking $booking): View
    {
        $this->pastikanBolehMelihat($request, $booking);

        $booking->load(['user', 'field.venue', 'payments' => fn ($query) => $query->with('verifier')->latest('id')]);

        return view('payments.show', compact('booking'));
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user()->is($request->user()), 403, 'Booking ini bukan milik Anda.');

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'proof.required' => 'Bukti transfer wajib dipilih.',
            'proof.mimes' => 'Bukti transfer harus berupa JPG, PNG, atau PDF.',
            'proof.*' => 'Bukti transfer gagal diunggah. Ukuran maksimal 2 MB.',
        ]);

        DB::transaction(function () use ($request, $booking): void {
            // Dikunci supaya klik ganda tidak menghasilkan dua pembayaran.
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            if (! $booking->bisaDibayar()) {
                throw ValidationException::withMessages(['proof' => 'Booking ini tidak sedang menunggu pembayaran.']);
            }

            $booking->payments()->create([
                'amount' => $booking->total_price,
                'proof_path' => $request->file('proof')->store('payments', 'local'),
            ]);
        });

        return redirect()->route('bookings.payments.show', $booking)
            ->with('success', 'Bukti transfer terkirim dan akan diperiksa admin.');
    }

    /** Admin menerima atau menolak pembayaran. Booking dikonfirmasi jika pembayaran diterima. */
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'note' => ['nullable', 'required_if:status,rejected', 'string', 'max:255'],
        ], [
            'status.*' => 'Keputusan tidak valid.',
            'note.required_if' => 'Alasan penolakan wajib diisi.',
            'note.*' => 'Alasan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($request, $payment, $data): void {
            $booking = Booking::lockForUpdate()->findOrFail($payment->booking_id);
            $payment->refresh();

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Pembayaran ini sudah diperiksa.']);
            }

            if ($data['status'] === 'approved') {
                if (! in_array($booking->status, ['pending', 'confirmed'], true)) {
                    throw ValidationException::withMessages(['status' => 'Booking sudah selesai atau dibatalkan, jadi pembayaran tidak bisa diterima.']);
                }

                if ($payment->amount !== $booking->total_price) {
                    throw ValidationException::withMessages(['status' => 'Total booking sudah berubah sejak bukti dikirim. Tolak pembayaran ini agar pelanggan bisa mengirim ulang.']);
                }

                $booking->update(['status' => 'confirmed']);
            }

            $payment->update([
                'status' => $data['status'],
                'note' => $data['status'] === 'rejected' ? $data['note'] : null,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
        });

        return redirect()->route('bookings.payments.show', $payment->booking_id)
            ->with('success', $data['status'] === 'approved' ? 'Pembayaran diterima dan booking dikonfirmasi.' : 'Pembayaran ditolak.');
    }

    /** Berkas disimpan di folder privat, jadi hanya bisa dibuka lewat halaman ini. */
    public function proof(Request $request, Payment $payment): StreamedResponse
    {
        $this->pastikanBolehMelihat($request, $payment->booking);
        abort_unless(Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->response($payment->proof_path, null, ['X-Content-Type-Options' => 'nosniff']);
    }

    private function pastikanBolehMelihat(Request $request, Booking $booking): void
    {
        abort_unless(
            $request->user()->isAdmin() || $booking->user()->is($request->user()),
            403,
            'Booking ini bukan milik Anda.'
        );
    }
}
