<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_dan_logout(): void
    {
        $user = User::factory()->create();

        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->get('/login')->assertRedirect('/');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    /** Memeriksa daftar route, supaya halaman baru tidak lupa dilindungi. */
    public function test_semua_halaman_selain_login_wajib_login(): void
    {
        $terbuka = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->getActionName(), 'App\\Http\\Controllers'))
            ->reject(fn ($route) => in_array('auth', $route->gatherMiddleware(), true))
            ->map(fn ($route) => $route->uri())
            ->unique()->values()->all();

        $this->assertSame(['login'], $terbuka);
        $this->get('/bookings')->assertRedirect('/login');
    }

    public function test_pelanggan_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->actingAs(User::factory()->create());
        $booking = Booking::factory()->create();

        foreach (['/venues', '/fields', '/facilities', '/teams', '/players', '/tournaments', '/users', '/reports', '/reports/bookings', "/bookings/{$booking->id}/edit"] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->put("/bookings/{$booking->id}", [])->assertForbidden();
        $this->delete("/bookings/{$booking->id}")->assertForbidden();
        $this->get('/')->assertOk()->assertDontSee(route('venues.index'));
    }

    public function test_pelanggan_hanya_mengelola_booking_sendiri(): void
    {
        $pelanggan = User::factory()->create();
        $orang_lain = User::factory()->create(['name' => 'Orang Lain']);
        $milik_orang = Booking::factory()->create(['user_id' => $orang_lain->id, 'status' => 'pending']);
        $this->actingAs($pelanggan);

        // user_id dan status dari form diabaikan untuk pelanggan.
        $this->get('/bookings/create')->assertOk()->assertDontSee('Orang Lain');
        $this->post('/bookings', [
            'user_id' => $orang_lain->id,
            'field_id' => Field::factory()->create()->id,
            'booking_date' => today()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => 'confirmed',
        ])->assertSessionHasNoErrors();
        $booking = $pelanggan->bookings()->firstOrFail();
        $this->assertSame('pending', $booking->status);

        $this->get('/bookings')->assertSee($booking->field->name)->assertDontSee('Orang Lain');
        $this->patch("/bookings/{$milik_orang->id}/cancel")->assertForbidden();

        $this->patch("/bookings/{$booking->id}/cancel")->assertSessionHas('success');
        $this->assertSame('cancelled', $booking->refresh()->status);

        $booking->update(['status' => 'confirmed']);
        $this->patch("/bookings/{$booking->id}/cancel")->assertSessionHas('error');
        $this->assertSame('confirmed', $booking->refresh()->status);
    }

    public function test_ganti_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $baru = ['password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru'];

        $this->get('/password')->assertOk();
        $this->put('/password', ['current_password' => 'salah', ...$baru])->assertSessionHasErrors('current_password');
        $this->put('/password', ['current_password' => 'password', ...$baru])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('rahasia-baru', $user->refresh()->password));
    }

    public function test_admin_mengelola_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $data = [
            'name' => 'Sari', 'email' => 'sari@example.com', 'level' => 'pelanggan',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ];

        $this->get('/users/create')->assertOk();
        $this->post('/users', $data)->assertRedirect('/users');
        $this->post('/users', $data)->assertSessionHasErrors('email');
        $sari = User::where('email', 'sari@example.com')->firstOrFail();

        // Password kosong: password lama tetap dipakai.
        $this->get("/users/{$sari->id}/edit")->assertOk();
        $this->put("/users/{$sari->id}", ['name' => 'Sari Dewi', 'email' => $sari->email, 'level' => 'admin', 'password' => ''])
            ->assertSessionHasNoErrors();
        $this->assertTrue($sari->refresh()->isAdmin());
        $this->assertTrue(Hash::check('rahasia123', $sari->password));
        $this->get('/users?cari=Dewi')->assertSee('Sari Dewi')->assertDontSee($admin->email);

        // Admin tidak bisa mengunci dirinya sendiri.
        $this->put("/users/{$admin->id}", ['name' => 'A', 'email' => $admin->email, 'level' => 'pelanggan'])->assertSessionHasErrors('level');
        $this->delete("/users/{$admin->id}")->assertSessionHas('error');
        $this->assertTrue($admin->refresh()->isAdmin());

        $booking = Booking::factory()->create(['user_id' => $sari->id]);
        $this->delete("/users/{$sari->id}")->assertSessionHas('error');
        $booking->delete();
        $this->delete("/users/{$sari->id}")->assertSessionHas('success');
        $this->assertModelMissing($sari);
    }
}
