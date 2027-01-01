<?php

namespace Tests\Feature;

use App\Models\ClientLogo;
use App\Models\CustomerReview;
use App\Models\User;
use Database\Seeders\CustomerReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerReviewResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_reviews_pages_render_and_navigation_appears(): void
    {
        $this->seed(CustomerReviewSeeder::class);

        $this->assertDatabaseCount('customer_reviews', 12);
        $review = CustomerReview::where('person', 'Rajesh Nair')->firstOrFail();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/customer-reviews')
            ->assertOk()
            ->assertSee('Clients')
            ->assertSee('Add Logo')
            ->assertSee('Client Logos')
            ->assertSee('Lakshmi Pillai')
            ->assertSee('Cholamandalam MS')
            ->assertSee('Delete');

        $this->actingAs($user)
            ->get('/admin/customer-reviews/create')
            ->assertOk()
            ->assertSee('Client Name')
            ->assertSee('Company / Organization')
            ->assertSee('Rating')
            ->assertSee('Client Quote')
            ->assertDontSee('Client Logo Image');

        $this->actingAs($user)
            ->get("/admin/customer-reviews/{$review->id}/edit")
            ->assertOk()
            ->assertSee('Rajesh Nair')
            ->assertDontSee('Client Logo Image');

        ClientLogo::create([
            'name' => 'Star Health',
            'image' => 'client-logos/star-health.png',
        ]);

        $this->getJson('/api/customer-reviews')
            ->assertOk()
            ->assertJsonStructure([
                'reviews' => [
                    '*' => ['id', 'person', 'company', 'rating', 'quote'],
                ],
            ]);

        $this->getJson('/api/client-logos')
            ->assertOk()
            ->assertJsonCount(1, 'logos')
            ->assertJsonPath('logos.0.name', 'Star Health')
            ->assertJsonStructure([
                'logos' => [
                    '*' => ['id', 'name', 'image_url'],
                ],
            ]);
    }
}
