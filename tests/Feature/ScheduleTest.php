<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2027-01-10 10:30:00');
    }

    /** @param  array<string, mixed>  $data */
    private function booking(Field $field, array $data = []): Booking
    {
        return Booking::factory()->create([
            'field_id' => $field->id,
            'booking_date' => '2027-01-11',
            'start_time' => '10:00:00',
            'end_time' => '11:30:00',
            'status' => 'confirmed',
            ...$data,
        ]);
    }

    public function test_jam_terisi_kosong_dan_batal_ditampilkan_dengan_benar(): void
    {
        $field = Field::factory()->create();
        $this->booking($field);
        $this->booking($field, ['start_time' => '15:00:00', 'end_time' => '16:00:00', 'status' => 'cancelled']);
        $this->booking($field, ['start_time' => '06:00:00', 'end_time' => '07:00:00']);

        $jadwal = $this->actingAs(User::factory()->create())
            ->get('/schedule?tanggal=2027-01-11')->assertOk()->viewData('jadwal')[$field->id];

        // Booking 10:00 - 11:30 memakai jam 10 dan 11. Booking jam 6 memperlebar tabel.
        $terisi = array_keys(array_filter($jadwal, fn (array $slot) => $slot['booking'] !== null));
        $this->assertSame([6, 10, 11], $terisi);
        $this->assertSame(range(6, 22), array_keys($jadwal));
    }

    public function test_jam_yang_sudah_lewat_tidak_bisa_dipesan(): void
    {
        $field = Field::factory()->create();
        $this->actingAs(User::factory()->create());

        $jadwal = $this->get('/schedule')->assertOk()->viewData('jadwal')[$field->id];
        $this->assertTrue($jadwal[10]['lewat']);
        $this->assertFalse($jadwal[11]['lewat']);

        $data = ['field_id' => $field->id, 'booking_date' => '2027-01-10', 'start_time' => '09:00', 'end_time' => '10:00'];
        $this->post('/bookings', $data)->assertSessionHasErrors('start_time');
        $this->post('/bookings', [...$data, 'start_time' => '11:00', 'end_time' => '12:00'])->assertSessionHasNoErrors();
    }

    public function test_pelanggan_tidak_melihat_nama_pemesan_lain(): void
    {
        $field = Field::factory()->create();
        $pelanggan = User::factory()->create();
        $this->booking($field, ['user_id' => User::factory()->create(['name' => 'Orang Lain'])->id]);
        $this->booking($field, ['user_id' => $pelanggan->id, 'start_time' => '13:00:00', 'end_time' => '14:00:00']);

        $this->actingAs($pelanggan)->get('/schedule?tanggal=2027-01-11')
            ->assertSee('Terisi')->assertSee('Milik Anda')->assertDontSee('Orang Lain');
        $this->actingAs(User::factory()->admin()->create())->get('/schedule?tanggal=2027-01-11')
            ->assertSee('Orang Lain');
    }

    public function test_filter_venue_tanggal_salah_dan_formulir_terisi_otomatis(): void
    {
        $field = Field::factory()->create();
        $lain = Field::factory()->create();
        Field::factory()->create(['is_active' => false, 'name' => 'Lapangan Tutup']);
        $this->actingAs(User::factory()->create());

        $this->get("/schedule?venue_id={$field->venue_id}")
            ->assertSee($field->name)->assertDontSee($lain->name)->assertDontSee('Lapangan Tutup');
        $this->get('/schedule?tanggal=besok')->assertOk()->assertSee('10 Januari 2027');
        $this->get('/schedule?tanggal[]=x')->assertOk();

        $this->get("/bookings/create?field_id={$field->id}&booking_date=2027-01-12&start_time=19:00&end_time=20:00")
            ->assertSee('value="2027-01-12"', false)->assertSee('value="19:00"', false);
        $this->get('/bookings/create?booking_date[]=x')->assertOk();
    }
}
