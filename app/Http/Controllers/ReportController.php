<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spipu\Html2Pdf\Html2Pdf;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    /** Laporan booking dalam rentang tanggal, dikirim sebagai PDF. */
    public function bookings(Request $request): Response
    {
        $data = $request->validate([
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'status' => ['nullable', Rule::in(array_keys(Booking::STATUS))],
        ], [
            'dari.*' => 'Tanggal awal wajib diisi dengan benar.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            'sampai.*' => 'Tanggal akhir wajib diisi dengan benar.',
            'status.in' => 'Status tidak valid.',
        ]);

        $semua_booking = Booking::with(['user', 'field.venue'])
            ->whereDate('booking_date', '>=', $data['dari'])
            ->whereDate('booking_date', '<=', $data['sampai'])
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        $html = view('reports.bookings', [
            'semua_booking' => $semua_booking,
            'dari' => Carbon::parse($data['dari']),
            'sampai' => Carbon::parse($data['sampai']),
            // Booking yang dibatalkan tidak dihitung sebagai pendapatan.
            'total' => $semua_booking->where('status', '!=', 'cancelled')->sum('total_price'),
        ])->render();

        $pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [15, 10, 15, 10]);
        $pdf->pdf->SetTitle('Laporan Booking');
        $pdf->writeHTML($html);

        return response($pdf->output('laporan-booking.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="laporan-booking.pdf"');
    }
}
