<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    private function data(Field $field, array $ubah = []): array
    {
        return [
            'user_id' => User::factory()->create()->id,
            'field_id' => $field->id,
            'booking_date' => today()->addDays(3)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'status' => 'pending',
            ...$ubah,
        ];
    }

    public function test_semua_halaman_bisa_dibuka_dengan_data_seeder(): void
    {
        $this->seed();
        $id = Booking::first()->id;

        foreach (['/', '/bookings', '/bookings/create', "/bookings/{$id}/edit"] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_tambah_ubah_dan_hapus_booking(): void
    {
        $field = Field::factory()->create(['price_per_hour' => 150000]);
        $data = $this->data($field, ['end_time' => '11:30']);

        $this->post('/bookings', $data)->assertRedirect('/bookings');
        $booking = Booking::firstOrFail();
        $this->assertSame(225000, $booking->total_price);

        // Harga lapangan naik: mengubah status saja tidak mengubah total lama.
        $field->update(['price_per_hour' => 200000]);
        $this->put("/bookings/{$booking->id}", [...$data, 'status' => 'confirmed'])->assertSessionHasNoErrors();
        $this->assertSame(225000, $booking->refresh()->total_price);
        $this->assertSame('confirmed', $booking->status);

        $this->put("/bookings/{$booking->id}", [...$data, 'end_time' => '12:00'])->assertSessionHasNoErrors();
        $this->assertSame(400000, $booking->refresh()->total_price);

        $this->delete("/bookings/{$booking->id}")->assertRedirect('/bookings');
        $this->assertModelMissing($booking);
    }

    public function test_jadwal_yang_bentrok_ditolak(): void
    {
        $field = Field::factory()->create();
        $this->post('/bookings', $this->data($field))->assertSessionHasNoErrors();

        foreach ([['11:00', '13:00'], ['09:00', '10:30'], ['10:30', '11:00'], ['09:00', '13:00']] as [$mulai, $selesai]) {
            $this->post('/bookings', $this->data($field, ['start_time' => $mulai, 'end_time' => $selesai]))
                ->assertSessionHasErrors(['start_time' => 'Lapangan sudah dibooking pada jam tersebut.']);
        }

        // Tepat setelah jadwal lain, di lapangan lain, dan di hari lain: boleh.
        $this->post('/bookings', $this->data($field, ['start_time' => '12:00', 'end_time' => '13:00']))->assertSessionHasNoErrors();
        $this->post('/bookings', $this->data(Field::factory()->create()))->assertSessionHasNoErrors();
        $this->post('/bookings', $this->data($field, ['booking_date' => today()->addDays(4)->format('Y-m-d')]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('bookings', 4);
    }

    public function test_jadwal_booking_yang_dibatalkan_bisa_dipakai_lagi(): void
    {
        $field = Field::factory()->create();
        $this->post('/bookings', $this->data($field, ['status' => 'cancelled']))->assertSessionHasNoErrors();
        $this->post('/bookings', $this->data($field))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_data_booking_yang_salah_ditolak(): void
    {
        $field = Field::factory()->create();

        $this->post('/bookings', [])->assertSessionHasErrors(['user_id', 'field_id', 'booking_date', 'start_time', 'end_time', 'status']);
        $this->post('/bookings', $this->data($field, ['end_time' => '09:00']))->assertSessionHasErrors('end_time');
        $this->post('/bookings', $this->data($field, ['booking_date' => today()->subDay()->format('Y-m-d')]))->assertSessionHasErrors('booking_date');
        $this->post('/bookings', $this->data(Field::factory()->create(['is_active' => false])))->assertSessionHasErrors('field_id');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_pencarian_filter_dan_paginasi_booking(): void
    {
        $budi = User::factory()->create(['name' => 'Budi Santoso']);
        $sari = User::factory()->create(['name' => 'Sari Dewi']);
        Booking::factory(6)->create(['user_id' => $budi->id, 'status' => 'pending']);
        Booking::factory()->create(['user_id' => $sari->id, 'status' => 'done']);

        $this->get('/bookings?cari=Sari')->assertSee('Sari Dewi')->assertDontSee('Budi Santoso');
        $this->get('/bookings?cari=Budi&status=done')->assertSee('Data booking tidak ditemukan.');
        $this->get('/bookings?status=pending')
            ->assertViewHas('semua_booking', fn ($b) => $b->count() === 5 && $b->total() === 6)
            ->assertSee('status=pending&amp;page=2', false);
    }
}
