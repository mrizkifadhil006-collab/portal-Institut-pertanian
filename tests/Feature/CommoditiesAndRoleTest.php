<?php

namespace Tests\Feature;

use App\Models\Commodity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommoditiesAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_commodities_page_is_accessible(): void
    {
        Commodity::create([
            'title' => 'Padi Inpari 32',
            'plot_location' => 'Kebun Percobaan Blok A',
            'status' => 'published',
            'description' => 'Komoditas uji coba unggulan.',
            'published_at' => now(),
        ]);

        $response = $this->get('/komoditas');
        $response->assertStatus(200);
    }

    public function test_commodity_slug_is_unique(): void
    {
        $first = Commodity::create([
            'title' => 'Jagung Manis Bonanza',
            'plot_location' => 'Blok A',
            'status' => 'published',
            'description' => 'Data pertama.',
        ]);

        $second = Commodity::create([
            'title' => 'Jagung Manis Bonanza',
            'plot_location' => 'Blok B',
            'status' => 'published',
            'description' => 'Data kedua.',
        ]);

        $this->assertNotSame($first->slug, $second->slug);
    }

    public function test_admin_can_create_commodity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.commodities.store'), [
            'title' => 'Kedelai Anjasmoro',
            'plot_location' => 'Kebun Percobaan Utara',
            'status' => 'published',
            'description' => 'Uji tanam musim kemarau.',
        ]);

        $response->assertRedirect(route('admin.commodities.index'));
        $this->assertDatabaseHas('commodities', ['title' => 'Kedelai Anjasmoro']);
    }

    public function test_validation_rejects_missing_required_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.commodities.store'), []);
        $response->assertSessionHasErrors(['title', 'plot_location', 'status', 'description']);
    }

    public function test_editor_is_forbidden_from_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $response = $this->actingAs($editor)->get('/admin/pengguna');
        $response->assertStatus(403);
    }
}