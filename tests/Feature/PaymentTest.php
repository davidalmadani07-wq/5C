<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $pelanggan;

    private User $admin;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->pelanggan = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $this->booking = Booking::factory()->create([
            'user_id' => $this->pelanggan->id, 'status' => 'pending', 'total_price' => 300000,
        ]);
    }

    /** PNG 1x1 asli, karena UploadedFile::fake()->image() membutuhkan ekstensi gd. */
    private function bukti(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('bukti.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }

    /** Berkas tiruan menebak jenis dari namanya, jadi isi yang menyamar diuji dengan berkas asli. */
    private function berkasAsli(string $nama, string $isi): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'bukti');
        file_put_contents($path, $isi);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $nama, null, null, true);
    }

    public function test_pelanggan_mengirim_bukti_dan_admin_menerima(): void
    {
        $url = "/bookings/{$this->booking->id}/payments";
        $this->actingAs($this->pelanggan)->get($url)->assertOk()->assertSee('Kirim Bukti');
        $this->post($url, ['proof' => $this->bukti()])->assertRedirect($url)->assertSessionHasNoErrors();

        $payment = Payment::firstOrFail();
        $this->assertSame(300000, $payment->amount);
        Storage::disk('local')->assertExists($payment->proof_path);

        // Selama diperiksa: tidak bisa mengirim lagi atau membatalkan booking.
        $this->post($url, ['proof' => $this->bukti()])->assertSessionHasErrors('proof');
        $this->patch("/bookings/{$this->booking->id}/cancel")->assertSessionHas('error');
        $this->assertDatabaseCount('payments', 1);

        $this->actingAs($this->admin)->get('/')->assertSee('1 pembayaran');
        $this->get('/payments')->assertOk()->assertSee($this->pelanggan->name);
        $this->get($url)->assertOk()->assertSee('Terima');
        $this->patch("/payments/{$payment->id}", ['status' => 'approved'])->assertSessionHasNoErrors();

        $this->assertSame('confirmed', $this->booking->refresh()->status);
        $this->assertSame('approved', $payment->refresh()->status);
        $this->assertTrue($payment->verifier->is($this->admin));
        $this->patch("/payments/{$payment->id}", ['status' => 'rejected', 'note' => 'x'])->assertSessionHasErrors('status');
        $this->actingAs($this->pelanggan)->get('/bookings')->assertSee('Lunas');
    }

    public function test_penolakan_wajib_beralasan_dan_pelanggan_bisa_mengirim_ulang(): void
    {
        $payment = Payment::factory()->create(['booking_id' => $this->booking->id]);

        $this->actingAs($this->admin);
        $this->patch("/payments/{$payment->id}", ['status' => 'rejected'])->assertSessionHasErrors('note');
        $this->patch("/payments/{$payment->id}", ['status' => 'rejected', 'note' => 'Nominal kurang'])->assertSessionHasNoErrors();
        $this->assertSame('pending', $this->booking->refresh()->status);

        $url = "/bookings/{$this->booking->id}/payments";
        $this->actingAs($this->pelanggan)->get($url)->assertSee('Nominal kurang')->assertSee('Kirim Bukti');
        $this->post($url, ['proof' => $this->bukti()])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('payments', 2);
    }

    public function test_pembayaran_dan_bukti_tidak_bisa_dibuka_orang_lain(): void
    {
        $path = $this->bukti()->store('payments', 'local');
        $payment = Payment::factory()->create(['booking_id' => $this->booking->id, 'proof_path' => $path]);
        $url = "/bookings/{$this->booking->id}/payments";

        $this->get("/payments/{$payment->id}/proof")->assertRedirect('/login');
        $this->actingAs($this->pelanggan)->get("/payments/{$payment->id}/proof")->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/payments')->assertForbidden();
        $this->patch("/payments/{$payment->id}", ['status' => 'approved'])->assertForbidden();

        $this->actingAs(User::factory()->create());
        $this->get($url)->assertForbidden();
        $this->post($url, ['proof' => $this->bukti()])->assertForbidden();
        $this->get("/payments/{$payment->id}/proof")->assertForbidden();

        $this->actingAs($this->admin)->get("/payments/{$payment->id}/proof")->assertOk();
    }

    public function test_berkas_yang_salah_ditolak(): void
    {
        $this->actingAs($this->pelanggan);
        $url = "/bookings/{$this->booking->id}/payments";

        foreach ([
            null,
            $this->berkasAsli('bukti.png', '<?php echo 1;'),
            $this->berkasAsli('bukti.png', '<!doctype html><script></script>'),
            UploadedFile::fake()->create('bukti.pdf', 3000, 'application/pdf'),
        ] as $berkas) {
            $this->post($url, ['proof' => $berkas])->assertSessionHasErrors('proof');
        }
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_pembayaran_tidak_diterima_jika_booking_batal_atau_total_berubah(): void
    {
        $payment = Payment::factory()->create(['booking_id' => $this->booking->id]);
        $this->actingAs($this->admin);

        $this->booking->update(['total_price' => 450000]);
        $this->patch("/payments/{$payment->id}", ['status' => 'approved'])->assertSessionHasErrors('status');
        $this->booking->update(['total_price' => 300000, 'status' => 'cancelled']);
        $this->patch("/payments/{$payment->id}", ['status' => 'approved'])->assertSessionHasErrors('status');
        $this->assertSame('pending', $payment->refresh()->status);
        $this->assertSame('cancelled', $this->booking->refresh()->status);

        // Booking yang punya riwayat pembayaran tidak boleh dihapus.
        $this->delete("/bookings/{$this->booking->id}")->assertSessionHas('error');
        $this->assertModelExists($this->booking);
    }
}
