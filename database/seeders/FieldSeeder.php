<?php

namespace Database\Seeders;

use App\Models\Field;
use App\Models\Venue;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Venue::all() as $venue) {
            foreach ([['Lapangan A', 'minisoccer', 200000], ['Lapangan B', 'minisoccer', 150000], ['Lapangan C', 'futsal', 100000]] as [$name, $type, $harga]) {
                Field::create([
                    'venue_id' => $venue->id,
                    'name' => $name,
                    'type' => $type,
                    'price_per_hour' => $harga,
                    'is_active' => true,
                ]);
            }
        }
    }
}
