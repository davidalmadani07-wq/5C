<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;

class VenueSeeder extends Seeder
{
    /** Nama, alamat, dan telepon di bawah ini hanya contoh. */
    public function run(): void
    {
        foreach ([
            ['Arena Banua', 'Banjarbaru', 'Jl. Contoh No. 1'],
            ['Intan Sport Center', 'Martapura', 'Jl. Contoh No. 2'],
            ['Barito Minisoccer', 'Banjarmasin', 'Jl. Contoh No. 3'],
        ] as $ke => [$name, $city, $address]) {
            Venue::create([
                'name' => $name,
                'city' => $city,
                'address' => $address,
                'phone' => '0800-0000-000'.($ke + 1),
                'description' => 'Rumput sintetis dengan lampu untuk bermain malam.',
            ]);
        }
    }
}
