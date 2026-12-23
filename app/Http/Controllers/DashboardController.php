<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Field;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Venue;

class DashboardController extends Controller
{
    public function index()
    {
        // Booking yang akan datang, tidak termasuk yang selesai atau dibatalkan.
        $booking_terdekat = Booking::with(['user', 'field.venue'])
            ->whereDate('booking_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'jumlah_booking' => Booking::count(),
            'jumlah_venue' => Venue::count(),
            'jumlah_lapangan' => Field::count(),
            'jumlah_fasilitas' => Facility::count(),
            'jumlah_tim' => Team::count(),
            'jumlah_turnamen' => Tournament::count(),
            'booking_terdekat' => $booking_terdekat,
        ]);
    }
}
