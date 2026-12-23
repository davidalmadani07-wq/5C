<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        Booking::factory(10)
            ->state(function () {
                $field = Field::inRandomOrder()->first();

                return [
                    'user_id' => User::inRandomOrder()->value('id'),
                    'field_id' => $field->id,
                    // Booking dari factory selalu 2 jam.
                    'total_price' => $field->price_per_hour * 2,
                ];
            })
            ->create();
    }
}