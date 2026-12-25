<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    private array $pesan = [
        'user_id.required' => 'Pemesan wajib dipilih.',
        'user_id.*' => 'Pemesan tidak ditemukan.',
        'field_id.required' => 'Lapangan wajib dipilih.',
        'field_id.*' => 'Lapangan tidak ditemukan.',
        'booking_date.required' => 'Tanggal wajib diisi.',
        'booking_date.date_format' => 'Format tanggal tidak valid.',
        'booking_date.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
        'start_time.required' => 'Jam mulai wajib diisi.',
        'start_time.date_format' => 'Format jam mulai tidak valid.',
        'end_time.required' => 'Jam selesai wajib diisi.',
        'end_time.date_format' => 'Format jam selesai tidak valid.',
        'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        'status.required' => 'Status wajib dipilih.',
        'status.in' => 'Status tidak valid.',
    ];

    public function index(Request $request)
    {
        $cari = $request->string('cari')->trim()->value();
        $status = $request->string('status')->value();

        // Pelanggan hanya melihat booking miliknya sendiri.
        $semua_booking = Booking::with(['user', 'field.venue', 'latestPayment'])
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->whereBelongsTo($request->user()))
            ->when($cari !== '', fn ($query) => $query->where(fn ($q) => $q
                ->whereHas('user', fn ($user) => $user->where('name', 'like', "%{$cari}%"))
                ->orWhereHas('field', fn ($field) => $field->where('name', 'like', "%{$cari}%"))))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('booking_date')
            ->orderBy('start_time')
            ->paginate(5)
            ->withQueryString();

        return view('bookings.index', compact('semua_booking', 'cari', 'status'));
    }

    /** Isian awal diambil dari URL jika pengguna datang dari halaman jadwal. */
    public function create(Request $request): View
    {
        $awal = array_filter($request->only(['field_id', 'booking_date', 'start_time', 'end_time']), 'is_string');

        return view('bookings.create', ['awal' => $awal, ...$this->pilihan()]);
    }

    public function store(Request $request)
    {
        $this->simpan($request, new Booking);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function edit(Booking $booking)
    {
        return view('bookings.edit', ['booking' => $booking, ...$this->pilihan($booking)]);
    }

    public function update(Request $request, Booking $booking)
    {
        $this->simpan($request, $booking);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil diubah.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->payments()->exists()) {
            return redirect()->route('bookings.index')
                ->with('error', 'Booking tidak bisa dihapus karena memiliki riwayat pembayaran. Ubah statusnya menjadi dibatalkan.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dihapus.');
    }

    /** Pelanggan membatalkan booking miliknya selama belum dikonfirmasi. */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user()->is($request->user()), 403, 'Booking ini bukan milik Anda.');

        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.index')
                ->with('error', 'Hanya booking yang masih menunggu yang bisa dibatalkan.');
        }

        if ($booking->payments()->whereIn('status', ['pending', 'approved'])->exists()) {
            return redirect()->route('bookings.index')
                ->with('error', 'Booking tidak bisa dibatalkan karena pembayarannya sudah dikirim.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }

    /** Validasi, cek jadwal, dan hitung harga. Dipakai oleh store dan update. */
    private function simpan(Request $request, Booking $booking): void
    {
        // Pelanggan hanya bisa memesan untuk dirinya sendiri dan menunggu konfirmasi admin.
        if (! $request->user()->isAdmin()) {
            $request->merge(['user_id' => $request->user()->id, 'status' => 'pending']);
        }

        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'field_id' => ['required', 'integer', 'exists:fields,id'],
            // Booking lama tetap boleh diubah walaupun tanggalnya sudah lewat.
            'booking_date' => ['required', 'date_format:Y-m-d', ...($booking->exists ? [] : ['after_or_equal:today'])],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'status' => ['required', Rule::in(array_keys(Booking::STATUS))],
        ], $this->pesan);

        // Admin tetap boleh mencatat pemesan yang datang langsung.
        if (! $request->user()->isAdmin() && Carbon::parse($data['booking_date'].' '.$data['start_time'])->isPast()) {
            throw ValidationException::withMessages(['start_time' => 'Jam tersebut sudah lewat.']);
        }

        // Samakan dengan format jam di database (JJ:MM:DD).
        $data['start_time'] .= ':00';
        $data['end_time'] .= ':00';

        $booking->fill($data);
        $field = Field::findOrFail($data['field_id']);

        if (! $field->is_active && $booking->isDirty('field_id')) {
            throw ValidationException::withMessages(['field_id' => 'Lapangan sedang tidak aktif.']);
        }

        if ($booking->status !== 'cancelled' && $this->bentrok($booking)) {
            throw ValidationException::withMessages(['start_time' => 'Lapangan sudah dibooking pada jam tersebut.']);
        }

        // Harga dihitung ulang hanya jika lapangan atau jamnya berubah.
        if ($booking->isDirty(['field_id', 'start_time', 'end_time'])) {
            $menit = Carbon::parse($data['start_time'])->diffInMinutes(Carbon::parse($data['end_time']));
            $booking->total_price = (int) round($field->price_per_hour * $menit / 60);
        }

        $booking->save();
    }

    /** Dua jadwal bentrok jika yang satu mulai sebelum yang lain selesai. */
    private function bentrok(Booking $booking): bool
    {
        return Booking::where('field_id', $booking->field_id)
            ->whereDate('booking_date', $booking->booking_date)
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<', $booking->end_time)
            ->where('end_time', '>', $booking->start_time)
            ->when($booking->exists, fn ($query) => $query->whereKeyNot($booking->id))
            ->exists();
    }

    /** Data untuk combobox pemesan dan lapangan pada form. */
    private function pilihan(?Booking $booking = null): array
    {
        return [
            'semua_user' => User::orderBy('name')->get(),
            'semua_lapangan' => Field::with('venue')
                ->where('is_active', true)
                ->orWhere('id', $booking?->field_id)
                ->orderBy('name')
                ->get(),
        ];
    }
}
