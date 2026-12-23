<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Field;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_crud_venue(): void
    {
        $data = ['name' => 'Arena Banua', 'city' => 'Banjarbaru', 'address' => 'Jl. A. Yani'];

        $this->get('/venues/create')->assertOk();
        $this->post('/venues', [])->assertSessionHasErrors(['name', 'city', 'address']);
        $this->post('/venues', $data)->assertRedirect('/venues');
        $venue = Venue::firstOrFail();

        $this->get("/venues/{$venue->id}/edit")->assertOk();
        $this->put("/venues/{$venue->id}", [...$data, 'city' => 'Martapura'])->assertSessionHasNoErrors();
        $this->get('/venues?cari=Martapura')->assertSee('Arena Banua');

        // Venue yang masih punya lapangan tidak boleh dihapus.
        $field = Field::factory()->create(['venue_id' => $venue->id]);
        $this->delete("/venues/{$venue->id}")->assertSessionHas('error');
        $this->assertModelExists($venue);

        $field->delete();
        $this->delete("/venues/{$venue->id}")->assertSessionHas('success');
        $this->assertModelMissing($venue);
    }

    public function test_crud_fasilitas(): void
    {
        $this->get('/facilities/create')->assertOk();
        $this->post('/facilities', ['name' => 'Toilet'])->assertRedirect('/facilities');
        $this->post('/facilities', ['name' => 'Toilet'])->assertSessionHasErrors('name');
        $facility = Facility::firstOrFail();

        $this->get("/facilities/{$facility->id}/edit")->assertOk();
        $this->put("/facilities/{$facility->id}", ['name' => 'Toilet'])->assertSessionHasNoErrors();
        $this->get('/facilities?cari=xyz')->assertSee('Data fasilitas tidak ditemukan.');

        $this->delete("/facilities/{$facility->id}")->assertSessionHas('success');
        $this->assertModelMissing($facility);
    }

    public function test_crud_lapangan_dengan_fasilitas(): void
    {
        [$toilet, $wifi] = [Facility::create(['name' => 'Toilet']), Facility::create(['name' => 'WiFi'])];
        $data = [
            'venue_id' => Venue::factory()->create()->id,
            'name' => 'Lapangan A',
            'type' => 'futsal',
            'price_per_hour' => 120000,
            'is_active' => 1,
            'facilities' => [$toilet->id],
        ];

        $this->get('/fields/create')->assertOk();
        $this->post('/fields', [...$data, 'type' => 'tenis', 'price_per_hour' => 0, 'facilities' => [999]])
            ->assertSessionHasErrors(['type', 'price_per_hour', 'facilities.0']);
        $this->post('/fields', $data)->assertRedirect('/fields');
        $field = Field::firstOrFail();
        $this->assertEquals([$toilet->id], $field->facilities->modelKeys());

        $this->get("/fields/{$field->id}/edit")->assertOk();
        $this->put("/fields/{$field->id}", [...$data, 'facilities' => [$wifi->id]])->assertSessionHasNoErrors();
        $this->assertEquals([$wifi->id], $field->refresh()->facilities->modelKeys());
        $this->get('/fields?cari=futsal')->assertSee('Lapangan A');

        // Lapangan yang sudah pernah dibooking tidak boleh dihapus.
        $booking = Booking::factory()->create(['field_id' => $field->id]);
        $this->delete("/fields/{$field->id}")->assertSessionHas('error');
        $booking->delete();
        $this->delete("/fields/{$field->id}")->assertSessionHas('success');
        $this->assertModelMissing($field);
    }
}
