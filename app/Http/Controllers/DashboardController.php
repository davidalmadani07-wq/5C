<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Field;
use App\Models\Payment;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Booking yang akan datang, tidak termasuk yang selesai atau dibatalkan.
        $booking_terdekat = Booking::with(['user', 'field.venue'])
            ->when(! $user->isAdmin(), fn ($query) => $query->whereBelongsTo($user))
            ->whereDate('booking_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        if (! $user->isAdmin()) {
            return view('dashboard', ['kotak' => [], 'booking_terdekat' => $booking_terdekat]);
        }

        return view('dashboard', [
            'kotak' => [
                ['Booking', Booking::count(), 'bookings.index', 'primary'],
                ['Venue', Venue::count(), 'venues.index', 'success'],
                ['Lapangan', Field::count(), 'fields.index', 'danger'],
                ['Fasilitas', Facility::count(), 'facilities.index', 'secondary'],
                ['Tim', Team::count(), 'teams.index', 'info'],
                ['Turnamen', Tournament::count(), 'tournaments.index', 'warning'],
            ],
            'booking_terdekat' => $booking_terdekat,
            'pembayaran_menunggu' => Payment::where('status', 'pending')->count(),
            ...$this->grafik(),
        ]);
    }

    /**
     * Data grafik untuk enam bulan: empat bulan lalu sampai bulan depan.
     *
     * @return array{per_bulan: Collection, skala: int, lapangan_teratas: Collection}
     */
    private function grafik(): array
    {
        $awal = today()->startOfMonth()->subMonths(4);
        $akhir = today()->startOfMonth()->addMonth()->endOfMonth();
        $periode = fn ($query) => $query->where('status', '!=', 'cancelled')
            ->whereDate('booking_date', '>=', $awal)
            ->whereDate('booking_date', '<=', $akhir);

        $bookings = Booking::where($periode)->get(['booking_date', 'total_price'])
            ->groupBy(fn (Booking $booking) => $booking->booking_date->format('Y-m'));

        $per_bulan = collect(range(0, 5))->map(function (int $ke) use ($awal, $bookings): array {
            $bulan = $awal->copy()->addMonths($ke);
            $isi = $bookings->get($bulan->format('Y-m'), collect());

            return [
                'nama' => $bulan->translatedFormat('F Y'),
                'singkat' => $bulan->translatedFormat('M'),
                'total' => (int) $isi->sum('total_price'),
                'jumlah' => $isi->count(),
            ];
        });

        return [
            'per_bulan' => $per_bulan,
            'skala' => $this->skala($per_bulan->max('total')),
            'lapangan_teratas' => Field::with('venue')
                ->withCount(['bookings as jumlah' => $periode])
                ->whereHas('bookings', $periode)
                ->orderByDesc('jumlah')
                ->orderBy('name')
                ->limit(5)
                ->get(),
        ];
    }

    /** Batas atas sumbu grafik, dibulatkan ke 1, 2, 5, atau 10 kali kelipatan sepuluh. */
    private function skala(int $terbesar): int
    {
        if ($terbesar <= 0) {
            return 100000;
        }

        $pangkat = 10 ** (strlen((string) $terbesar) - 1);

        foreach ([1, 2, 5] as $kali) {
            if ($terbesar <= $kali * $pangkat) {
                return $kali * $pangkat;
            }
        }

        return 10 * $pangkat;
    }
}
