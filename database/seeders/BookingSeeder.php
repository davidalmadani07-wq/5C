<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /** Setiap baris memakai tanggal berbeda, jadi tidak ada jadwal yang bentrok. */
    public function run(): void
    {
        $semua_user = User::where('level', 'pelanggan')->orderBy('id')->get();
        $semua_lapangan = Field::orderBy('id')->get();

        // Selisih hari dari hari ini, urutan pelanggan, urutan lapangan, jam mulai, lama, dan status.
        foreach ([
            [-95, 1, 0, 16, 2, 'done'], [-70, 2, 1, 19, 2, 'done'], [-64, 3, 0, 20, 1, 'done'],
            [-41, 0, 0, 19, 2, 'done'], [-36, 4, 3, 16, 2, 'done'], [-33, 1, 4, 19, 1, 'done'],
            [-15, 2, 0, 16, 2, 'done'], [-9, 5, 1, 20, 2, 'done'], [-4, 3, 6, 19, 2, 'cancelled'],
            [1, 0, 0, 19, 2, 'confirmed'], [2, 1, 1, 16, 2, 'confirmed'], [3, 2, 3, 20, 1, 'pending'],
            [4, 0, 1, 16, 2, 'pending'], [6, 4, 0, 19, 2, 'pending'], [9, 5, 7, 8, 2, 'confirmed'],
        ] as [$hari, $user, $lapangan, $jam, $lama, $status]) {
            $field = $semua_lapangan[$lapangan];

            Booking::create([
                'user_id' => $semua_user[$user]->id,
                'field_id' => $field->id,
                'booking_date' => today()->addDays($hari),
                'start_time' => sprintf('%02d:00:00', $jam),
                'end_time' => sprintf('%02d:00:00', $jam + $lama),
                'total_price' => $field->price_per_hour * $lama,
                'status' => $status,
            ]);
        }
    }
}
