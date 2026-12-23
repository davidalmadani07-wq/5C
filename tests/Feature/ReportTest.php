<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_laporan_booking_berisi_data_sesuai_periode(): void
    {
        Booking::factory()->create(['booking_date' => '2027-01-01', 'total_price' => 100000, 'status' => 'done']);
        Booking::factory()->create(['booking_date' => '2027-01-31', 'total_price' => 200000, 'status' => 'pending']);
        Booking::factory()->create(['booking_date' => '2027-01-15', 'total_price' => 400000, 'status' => 'cancelled']);
        Booking::factory()->create(['booking_date' => '2027-02-01', 'total_price' => 800000, 'status' => 'done']);

        $isi = [];
        View::composer('reports.bookings', function ($view) use (&$isi) {
            $isi = $view->getData();
        });

        $this->get('/reports')->assertOk();
        $response = $this->get('/reports/bookings?dari=2027-01-01&sampai=2027-01-31')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertCount(3, $isi['semua_booking']);
        $this->assertSame(300000, $isi['total']);

        $this->get('/reports/bookings?dari=2027-01-01&sampai=2027-01-31&status=done')->assertOk();
        $this->assertCount(1, $isi['semua_booking']);
    }

    public function test_laporan_kosong_tetap_bisa_dicetak_dan_tanggal_salah_ditolak(): void
    {
        $this->get('/reports/bookings?dari=2030-01-01&sampai=2030-01-31')->assertOk();
        $this->get('/reports/bookings?dari=2027-01-31&sampai=2027-01-01')->assertSessionHasErrors('sampai');
        $this->get('/reports/bookings')->assertSessionHasErrors(['dari', 'sampai']);
    }
}
