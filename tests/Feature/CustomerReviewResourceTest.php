<?php

namespace Tests\Feature;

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
            ->assertSee('Customer Reviews')
            ->assertSee('Rajesh Nair')
            ->assertSee('Star Health Insurance')
            ->assertSee('Delete');

        $this->actingAs($user)
            ->get('/admin/customer-reviews/create')
            ->assertOk()
            ->assertSee('Reviewer Name')
            ->assertSee('Company / Organization')
            ->assertSee('Rating')
            ->assertSee('Review Quote');

        $this->actingAs($user)
            ->get("/admin/customer-reviews/{$review->id}/edit")
            ->assertOk()
            ->assertSee('Rajesh Nair');
    }
}
