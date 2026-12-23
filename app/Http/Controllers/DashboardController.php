<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Field;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Venue;
use Illuminate\Http\Request;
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
        ]);
    }
}
