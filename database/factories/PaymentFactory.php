<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory()->state(['status' => 'pending']),
            'amount' => fn (array $attributes) => Booking::find($attributes['booking_id'])->total_price,
            'proof_path' => 'payments/contoh.png',
            'status' => 'pending',
        ];
    }
}
