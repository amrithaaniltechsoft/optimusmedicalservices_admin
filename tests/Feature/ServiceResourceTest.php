<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_pages_render_and_auto_slug_works(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->assertDatabaseCount('services', 3);
        $service = Service::where('slug', 'insurance-and-claims-management')->firstOrFail();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/services')
            ->assertOk()
            ->assertSee('Services')
            ->assertSee('Insurance &amp; Claims Management', false)
            ->assertSee('Data Analytics &amp; Fraud Investigation', false)
            ->assertSee('Specialised Investigation &amp; Quality Assurance', false)
            ->assertSee('/storage/services/service-default.png')
            ->assertSee('Delete');

        $this->actingAs($user)
            ->get('/admin/services/create')
            ->assertOk()
            ->assertDontSee('data.slug')
            ->assertDontSee('Service Number')
            ->assertSee('Meta Title')
            ->assertSee('Meta Description')
            ->assertSee('Meta Keywords');

        $created = Service::create(['title' => 'Bill Verification']);
        $this->assertSame('bill-verification', $created->slug);

        $duplicate = Service::create(['title' => 'Bill Verification']);
        $this->assertSame('bill-verification-2', $duplicate->slug);

        $this->actingAs($user)
            ->get("/admin/services/{$service->id}/edit")
            ->assertOk()
            ->assertSee($service->title);
    }
}
