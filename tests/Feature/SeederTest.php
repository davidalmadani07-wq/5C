<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_data_contoh_lengkap_dan_tidak_bentrok(): void
    {
        Storage::fake('local');
        $this->seed();

        $bentrok = Booking::where('status', '!=', 'cancelled')->get()
            ->groupBy(fn (Booking $booking) => $booking->field_id.'|'.$booking->booking_date->format('Y-m-d'))
            ->filter(fn ($grup) => $grup->count() > 1);
        $this->assertCount(0, $bentrok);

        $peringkat = Tournament::where('status', 'finished')->firstOrFail()->teams->pluck('pivot.final_rank')->sort()->values()->all();
        $this->assertSame([1, 2, 3, 4], $peringkat);

        $pelanggan = User::where('email', 'pelanggan@minisoccer.test')->firstOrFail();
        $this->assertTrue($pelanggan->bookings->contains(fn (Booking $booking) => $booking->status === 'pending' && $booking->bisaDibayar()));

        $this->actingAs(User::where('level', 'admin')->firstOrFail());
        $this->get('/')->assertOk()->assertSee('1 pembayaran');
        $this->get('/standings')->assertOk()->assertSee('Juara');
        $this->get('/payments/'.Payment::firstOrFail()->id.'/proof')->assertOk()->assertHeader('Content-Type', 'application/pdf');
    }
}
