<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Spipu\Html2Pdf\Html2Pdf;

class PaymentSeeder extends Seeder
{
    private const BUKTI = 'payments/contoh-bukti.pdf';

    /** Booking yang dikonfirmasi atau selesai sudah lunas, dan satu booking menunggu diperiksa. */
    public function run(): void
    {
        if (! Storage::disk('local')->exists(self::BUKTI)) {
            $pdf = new Html2Pdf('P', 'A5', 'en');
            $pdf->writeHTML('<page><h2>CONTOH BUKTI TRANSFER</h2><p>Hanya data contoh, bukan transaksi asli.</p></page>');
            Storage::disk('local')->put(self::BUKTI, $pdf->output('contoh-bukti.pdf', 'S'));
        }

        $admin = User::where('level', 'admin')->firstOrFail();

        foreach (Booking::whereIn('status', ['confirmed', 'done'])->get() as $booking) {
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'proof_path' => self::BUKTI,
                'status' => 'approved',
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);
        }

        // Booking pelanggan contoh dilewati supaya alur pembayaran bisa dicoba.
        $menunggu = Booking::where('status', 'pending')
            ->whereRelation('user', 'email', '!=', 'pelanggan@minisoccer.test')
            ->firstOrFail();

        Payment::create(['booking_id' => $menunggu->id, 'amount' => $menunggu->total_price, 'proof_path' => self::BUKTI]);
    }
}
