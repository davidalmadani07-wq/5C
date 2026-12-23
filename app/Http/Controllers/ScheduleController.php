<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /** Jam pertama dan jam terakhir yang bisa dimulai (08.00 sampai 23.00). */
    private const JAM_BUKA = 8;

    private const JAM_AKHIR = 22;

    public function index(Request $request): View
    {
        $input = $request->query('tanggal');
        $tanggal = is_string($input) && Carbon::hasFormat($input, 'Y-m-d') ? Carbon::parse($input) : today();
        $venue_id = $request->integer('venue_id');

        $semua_lapangan = Field::with([
            'venue',
            'bookings' => fn ($query) => $query->with('user')
                ->whereDate('booking_date', $tanggal)
                ->where('status', '!=', 'cancelled')
                ->orderBy('start_time'),
        ])
            ->where('is_active', true)
            ->when($venue_id, fn ($query) => $query->where('venue_id', $venue_id))
            ->orderBy('venue_id')
            ->orderBy('name')
            ->get();

        $semua_jam = $this->jam($semua_lapangan);
        $jadwal = [];

        foreach ($semua_lapangan as $field) {
            foreach ($semua_jam as $jam) {
                $jadwal[$field->id][$jam] = $this->slot($field, $tanggal, $jam);
            }
        }

        return view('schedule.index', [
            'semua_lapangan' => $semua_lapangan,
            'semua_venue' => Venue::orderBy('name')->get(),
            'semua_jam' => $semua_jam,
            'jadwal' => $jadwal,
            'tanggal' => $tanggal,
            'venue_id' => $venue_id,
        ]);
    }

    /**
     * Jam buka, diperlebar jika ada booking di luar jam tersebut.
     *
     * @param  Collection<int, Field>  $semua_lapangan
     * @return list<int>
     */
    private function jam(Collection $semua_lapangan): array
    {
        $bookings = $semua_lapangan->pluck('bookings')->flatten();
        $awal = $bookings->map(fn (Booking $booking) => (int) substr($booking->start_time, 0, 2))->push(self::JAM_BUKA)->min();
        $akhir = $bookings->map(fn (Booking $booking) => (int) ceil(Carbon::parse($booking->end_time)->secondsSinceMidnight() / 3600) - 1)
            ->push(self::JAM_AKHIR)->max();

        return range($awal, $akhir);
    }

    /**
     * Sebuah jam dianggap terisi jika ada booking yang memakai sebagian saja dari jam itu.
     *
     * @return array{booking: ?Booking, lewat: bool, mulai: string, selesai: string}
     */
    private function slot(Field $field, Carbon $tanggal, int $jam): array
    {
        $mulai = sprintf('%02d:00', $jam);
        $selesai = $jam === 23 ? '23:59' : sprintf('%02d:00', $jam + 1);

        return [
            'booking' => $field->bookings->first(
                fn (Booking $booking) => $booking->start_time < $selesai.':00' && $booking->end_time > $mulai.':00'
            ),
            'lewat' => $tanggal->copy()->setTime($jam, 0)->isPast(),
            'mulai' => $mulai,
            'selesai' => $selesai,
        ];
    }
}
