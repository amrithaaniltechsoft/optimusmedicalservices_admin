<?php

namespace Tests\Feature;

use App\Models\NewsEvent;
use App\Models\User;
use Database\Seeders\NewsEventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsEventResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_events_pages_render_and_navigation_appears(): void
    {
        $this->seed(NewsEventSeeder::class);

        $this->assertDatabaseCount('news_events', 14);
        $article = NewsEvent::where('slug', 'unmasking-insurance-fraud-healthcare-systems')->firstOrFail();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/news-events')
            ->assertOk()
            ->assertSee('News &amp; Achievements', false)
            ->assertSee('Building Transparent Partnerships')
            ->assertSee('/storage/news-events/personal-accident.jpg')
            ->assertSee('Delete');

        $this->actingAs($user)
            ->get('/admin/news-events/create')
            ->assertOk()
            ->assertDontSee('Or Image URL')
            ->assertDontSee('Published')
            ->assertDontSee('data.slug')
            ->assertDontSee('Content &amp; Key Takeaways', false)
            ->assertSee('More Images')
            ->assertSee('Additional Images')
            ->assertSee('Meta Title')
            ->assertSee('Meta Description')
            ->assertSee('Meta Keywords');

        $created = NewsEvent::create([
            'title' => 'New Medical Event',
            'gallery_images' => ['news-events/gallery/sample-1.jpg', 'news-events/gallery/sample-2.jpg'],
        ]);
        $this->assertSame('new-medical-event', $created->slug);

        $duplicate = NewsEvent::create(['title' => 'New Medical Event']);
        $this->assertSame('new-medical-event-2', $duplicate->slug);

        $this->actingAs($user)
            ->get("/admin/news-events/{$article->id}/edit")
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee('fi-fo-rich-editor')
            ->assertDontSee('Content &amp; Key Takeaways', false)
            ->assertSee('More Images')
            ->assertSee('Additional Images');

        $this->getJson("/api/news-events/{$created->slug}")
            ->assertOk()
            ->assertJsonCount(2, 'article.gallery_images')
            ->assertJsonPath('article.gallery_images.0', Storage::disk('public')->url('news-events/gallery/sample-1.jpg'));
    }
}
