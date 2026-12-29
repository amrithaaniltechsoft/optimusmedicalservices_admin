<?php

use App\Models\AboutPillar;
use App\Models\BannerImage;
use App\Models\CompanyScale;
use App\Models\ContactBanner;
use App\Models\ContactDetail;
use App\Models\CustomerReview;
use App\Models\NewsEvent;
use App\Models\OptimusStory;
use App\Models\PageHero;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\TrustStrip;
use Illuminate\Support\Facades\Route;

Route::get('/home-banner', function () {
    $banner = BannerImage::query()
        ->latest('updated_at')
        ->latest('id')
        ->first();

    if (! $banner || ! $banner->image) {
        return response()->json(['banner' => null]);
    }

    return response()->json([
        'banner' => [
            'id' => $banner->id,
            'title' => $banner->title,
            'kicker' => $banner->kicker ?: 'Optimus Medical Services',
            'heading' => $banner->heading ?: 'Your Trusted Partner in Claims Verification.',
            'description' => $banner->description ?: 'Investigating. Protecting. Delivering Truth. We specialize in health insurance medical claim investigations, bringing accuracy, integrity and transparency to every verification.',
            'alt_text' => $banner->alt_text ?: 'Medical claims verification and healthcare investigation',
            'image_url' => $banner->image_url,
            'updated_at' => $banner->updated_at?->toIso8601String(),
        ],
    ]);
});

Route::get('/optimus-story', function () {
    $story = OptimusStory::query()
        ->latest('updated_at')
        ->latest('id')
        ->first();

    if (! $story) {
        return response()->json(['story' => null]);
    }

    return response()->json([
        'story' => [
            'id' => $story->id,
            'eyebrow' => $story->eyebrow,
            'title' => $story->title,
            'description' => $story->description,
            'image_1_url' => $story->image_1_url,
            'image_2_url' => $story->image_2_url,
            'image_3_url' => $story->image_3_url,
            'foundation_year' => $story->foundation_year,
            'foundation_title' => $story->foundation_title,
            'foundation_subtitle' => $story->foundation_subtitle,
            'values' => array_values(array_filter($story->values ?? [])),
            'updated_at' => $story->updated_at?->toIso8601String(),
        ],
    ]);
});

Route::get('/company-scale', function () {
    $scale = CompanyScale::query()
        ->latest('updated_at')
        ->latest('id')
        ->first();

    if (! $scale) {
        return response()->json(['scale' => null]);
    }

    $stats = collect($scale->stats ?? [])
        ->filter(fn ($stat): bool => is_array($stat) && filled($stat['label'] ?? null))
        ->map(fn (array $stat): array => [
            'target' => (int) ($stat['target'] ?? 0),
            'suffix' => (string) ($stat['suffix'] ?? ''),
            'label' => (string) $stat['label'],
        ])
        ->values()
        ->all();

    return response()->json([
        'scale' => [
            'id' => $scale->id,
            'eyebrow' => $scale->eyebrow,
            'title' => $scale->title,
            'description' => $scale->description,
            'button_label' => $scale->button_label,
            'stats' => $stats,
            'updated_at' => $scale->updated_at?->toIso8601String(),
        ],
    ]);
});

Route::get('/trust-strip', function () {
    $strip = TrustStrip::query()
        ->latest('updated_at')
        ->latest('id')
        ->first();

    if (! $strip) {
        return response()->json(['trust_strip' => null]);
    }

    return response()->json([
        'trust_strip' => [
            'id' => $strip->id,
            'heading' => $strip->heading,
            'image_url' => $strip->image_url,
            'image_alt' => $strip->image_alt ?: 'Medical investigation team across South India',
            'card_1_title' => $strip->card_1_title,
            'card_1_description' => $strip->card_1_description,
            'card_2_title' => $strip->card_2_title,
            'card_2_description' => $strip->card_2_description,
            'updated_at' => $strip->updated_at?->toIso8601String(),
        ],
    ]);
});

Route::get('/contact-banner', function () {
    $banner = ContactBanner::query()
        ->latest('updated_at')
        ->latest('id')
        ->first();

    if (! $banner) {
        return response()->json(['contact_banner' => null]);
    }

    return response()->json([
        'contact_banner' => [
            'id' => $banner->id,
            'eyebrow' => $banner->eyebrow,
            'heading' => $banner->heading,
            'description' => $banner->description,
            'button_label' => $banner->button_label,
            'button_href' => $banner->button_href,
            'image_url' => $banner->image_url,
            'image_alt' => $banner->image_alt ?: 'Connect with Optimus Medical Services',
            'updated_at' => $banner->updated_at?->toIso8601String(),
        ],
    ]);
});

Route::get('/about-pillars', function () {
    $record = AboutPillar::query()
        ->latest('updated_at')
        ->latest('id')
        ->first();

    $pillars = collect($record?->pillars ?? [])
        ->filter(fn ($pillar): bool => is_array($pillar) && filled($pillar['title'] ?? null))
        ->map(fn (array $pillar): array => [
            'title' => (string) $pillar['title'],
            'description' => (string) ($pillar['description'] ?? ''),
        ])
        ->values()
        ->all();

    return response()->json([
        'pillars' => $pillars,
        'updated_at' => $record?->updated_at?->toIso8601String(),
    ]);
});

Route::get('/contact-details', function () {
    $detail = ContactDetail::query()
        ->latest('updated_at')
        ->latest('id')
        ->first();

    if (! $detail) {
        return response()->json(['contact_details' => null]);
    }

    return response()->json([
        'contact_details' => [
            'id' => $detail->id,
            'eyebrow' => $detail->eyebrow,
            'heading' => $detail->heading,
            'description' => $detail->description,
            'address' => $detail->address,
            'phone' => $detail->phone,
            'phone_href' => $detail->phone_href,
            'email' => $detail->email,
            'office_image_url' => $detail->office_image_url,
            'office_image_alt' => $detail->office_image_alt ?: 'Optimus Medical Services Kochi office',
            'updated_at' => $detail->updated_at?->toIso8601String(),
        ],
    ]);
});

Route::get('/seo/{pageKey}', function (string $pageKey) {
    $seo = SeoSetting::query()
        ->where('page_key', $pageKey)
        ->first();

    if (! $seo) {
        return response()->json(['seo' => null]);
    }

    return response()->json([
        'seo' => [
            'page_key' => $seo->page_key,
            'page_name' => $seo->page_name,
            'meta_title' => $seo->meta_title,
            'meta_description' => $seo->meta_description,
            'meta_keywords' => $seo->meta_keywords,
            'og_title' => $seo->og_title,
            'og_description' => $seo->og_description,
            'og_image_url' => $seo->og_image_url,
            'canonical_url' => $seo->canonical_url,
            'robots' => $seo->robots,
            'updated_at' => $seo->updated_at?->toIso8601String(),
        ],
    ]);
});

Route::get('/customer-reviews', function () {
    $reviews = CustomerReview::query()
        ->latest('id')
        ->get(['id', 'person', 'company', 'rating', 'quote'])
        ->map(fn (CustomerReview $review): array => [
            'id' => $review->id,
            'person' => $review->person,
            'company' => $review->company,
            'rating' => (int) ($review->rating ?: 5),
            'quote' => $review->quote,
        ])
        ->values()
        ->all();

    return response()->json([
        'reviews' => $reviews,
    ]);
});

$formatNewsEvent = static fn (NewsEvent $article): array => [
    'id' => $article->id,
    'slug' => $article->slug,
    'title' => $article->title,
    'category' => $article->category ?: 'Insights',
    'date' => $article->published_date?->format('d M Y') ?? '',
    'image_url' => $article->image_url,
    'excerpt' => $article->excerpt ?: '',
    'paragraphs' => array_values(array_filter($article->paragraphs ?? [])),
    'key_takeaways' => array_values(array_filter($article->key_takeaways ?? [])),
    'meta_title' => $article->meta_title,
    'meta_description' => $article->meta_description,
    'meta_keywords' => $article->meta_keywords,
];

Route::get('/news-events', function () use ($formatNewsEvent) {
    $articles = NewsEvent::query()
        ->where('is_published', true)
        ->orderByDesc('published_date')
        ->orderByDesc('id')
        ->get()
        ->map($formatNewsEvent)
        ->values()
        ->all();

    return response()->json([
        'articles' => $articles,
    ]);
});

Route::get('/news-events/{slug}', function (string $slug) use ($formatNewsEvent) {
    $article = NewsEvent::query()
        ->where('is_published', true)
        ->where('slug', $slug)
        ->first();

    if (! $article) {
        return response()->json(['article' => null, 'related' => []], 404);
    }

    $related = NewsEvent::query()
        ->where('is_published', true)
        ->whereKeyNot($article->getKey())
        ->orderByDesc('published_date')
        ->orderByDesc('id')
        ->limit(4)
        ->get()
        ->map($formatNewsEvent)
        ->values()
        ->all();

    return response()->json([
        'article' => $formatNewsEvent($article),
        'related' => $related,
    ]);
});

$formatService = static function (Service $service, int $index = 0): array {
    $process = collect($service->process ?? [])
        ->filter(fn ($item): bool => is_array($item) && filled($item['step'] ?? null))
        ->map(fn (array $item): array => [
            'step' => (string) $item['step'],
            'detail' => (string) ($item['detail'] ?? ''),
        ])
        ->values()
        ->all();

    return [
        'id' => $service->id,
        'number' => $service->number ?: str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
        'slug' => $service->slug,
        'title' => $service->title,
        'short_description' => $service->short_description ?: '',
        'overview' => $service->overview ?: '',
        'image_url' => $service->image_url,
        'highlights' => array_values(array_filter($service->highlights ?? [])),
        'process' => $process,
        'meta_title' => $service->meta_title,
        'meta_description' => $service->meta_description,
        'meta_keywords' => $service->meta_keywords,
    ];
};

Route::get('/services', function () use ($formatService) {
    $services = Service::query()
        ->orderBy('id')
        ->get()
        ->values()
        ->map(fn (Service $service, int $index): array => $formatService($service, $index))
        ->all();

    return response()->json([
        'services' => $services,
    ]);
});

Route::get('/services/{slug}', function (string $slug) use ($formatService) {
    $all = Service::query()
        ->orderBy('id')
        ->get()
        ->values();

    $matchedIndex = $all->search(fn (Service $item): bool => $item->slug === $slug);

    if ($matchedIndex === false) {
        return response()->json(['service' => null, 'related' => []], 404);
    }

    $service = $all->get($matchedIndex);
    $related = $all
        ->filter(fn (Service $item): bool => $item->id !== $service->id)
        ->values()
        ->map(fn (Service $item, int $index): array => $formatService($item, $index))
        ->all();

    return response()->json([
        'service' => $formatService($service, (int) $matchedIndex),
        'related' => $related,
    ]);
});

Route::get('/page-heroes/{pageKey}', function (string $pageKey) {
    $hero = PageHero::query()
        ->where('page_key', $pageKey)
        ->first();

    if (! $hero) {
        return response()->json(['hero' => null]);
    }

    return response()->json([
        'hero' => [
            'page_key' => $hero->page_key,
            'eyebrow' => $hero->eyebrow,
            'title' => $hero->title,
            'description' => $hero->description,
            'image_url' => $hero->image_url,
            'updated_at' => $hero->updated_at?->toIso8601String(),
        ],
    ]);
});
