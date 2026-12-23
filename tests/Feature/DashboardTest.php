<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_grafik_admin_menghitung_booking_yang_tidak_dibatalkan(): void
    {
        // Tanggal 31 menguji perpindahan bulan yang lebih pendek.
        Carbon::setTestNow('2027-03-31 09:00:00');
        $ramai = Field::factory()->create();
        $sepi = Field::factory()->create();
        foreach ([
            [$ramai, '2026-11-01', 100000, 'done'],
            [$ramai, '2027-02-28', 200000, 'confirmed'],
            [$sepi, '2027-02-01', 300000, 'pending'],
            [$ramai, '2027-04-30', 50000, 'pending'],
            [$sepi, '2027-02-10', 900000, 'cancelled'],
            [$sepi, '2026-10-31', 900000, 'done'],
            [$sepi, '2027-05-01', 900000, 'pending'],
        ] as [$field, $tanggal, $harga, $status]) {
            Booking::factory()->create(['field_id' => $field->id, 'booking_date' => $tanggal, 'total_price' => $harga, 'status' => $status]);
        }

        $response = $this->actingAs(User::factory()->admin()->create())->get('/')->assertOk();

        $this->assertSame([100000, 0, 0, 500000, 0, 50000], $response->viewData('per_bulan')->pluck('total')->all());
        $this->assertSame([1, 0, 0, 2, 0, 1], $response->viewData('per_bulan')->pluck('jumlah')->all());
        $this->assertSame([$ramai->id => 3, $sepi->id => 1], $response->viewData('lapangan_teratas')->pluck('jumlah', 'id')->all());
        $this->assertSame(500000, $response->viewData('skala'));
    }

    public function test_grafik_kosong_tidak_error_dan_tidak_tampil_untuk_pelanggan(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/')->assertOk()->assertSee('Nilai Booking per Bulan');
        $this->actingAs(User::factory()->create())->get('/')->assertOk()->assertDontSee('Nilai Booking per Bulan');
    }
}
