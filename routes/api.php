<?php

use App\Models\AboutPillar;
use App\Models\BannerImage;
use App\Models\ClientLogo;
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
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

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
            'kicker' => $banner->kicker,
            'heading' => $banner->heading,
            'description' => $banner->description,
            'alt_text' => $banner->alt_text,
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
            'image_alt' => $strip->image_alt,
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
            'image_alt' => $banner->image_alt,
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
            'phone_2' => $detail->phone_2,
            'phone_2_href' => $detail->phone_2_href,
            'email' => $detail->email,
            'office_image_url' => $detail->office_image_url,
            'office_image_alt' => $detail->office_image_alt,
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

Route::get('/client-logos', function () {
    $logos = ClientLogo::query()
        ->latest('id')
        ->get(['id', 'name', 'image'])
        ->map(fn (ClientLogo $logo): array => [
            'id' => $logo->id,
            'name' => $logo->name ?? '',
            'image_url' => $logo->image_url,
        ])
        ->filter(fn (array $logo): bool => filled($logo['image_url']))
        ->values()
        ->all();

    return response()->json([
        'logos' => $logos,
    ]);
});

$formatNewsEvent = static fn (NewsEvent $article): array => [
    'id' => $article->id,
    'slug' => $article->slug,
    'title' => $article->title,
    'category' => $article->category ?? '',
    'date' => $article->published_date?->format('d M Y') ?? '',
    'image_url' => $article->image_url,
    'gallery_images' => $article->gallery_image_urls,
    'excerpt' => $article->excerpt ?? '',
    'paragraphs' => array_values(array_filter($article->paragraphs ?? [])),
    'key_takeaways_heading' => $article->key_takeaways_heading ?: 'What this means for claims verification',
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
        'overview_heading' => $service->overview_heading ?: "How we verify {$service->title}",
        'overview' => $service->overview ?: '',
        'image_url' => $service->image_url,
        'highlights_heading' => $service->highlights_heading ?: 'What we audit & validate',
        'highlights' => array_values(array_filter($service->highlights ?? [])),
        'process_heading' => $service->process_heading ?: 'Step-by-step investigation process',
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

Route::post('/contact', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'service' => ['nullable', 'string', 'max:255'],
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'phone' => ['nullable', 'string', 'max:50', 'regex:/^\d+$/'],
        'message' => ['required', 'string', 'max:5000'],
    ], [
        'phone.regex' => 'Phone number must contain digits only.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'ok' => false,
            'error' => $validator->errors()->first(),
        ], 422);
    }

    $validated = $validator->validated();
    $serviceName = trim((string) ($validated['service'] ?? ''));
    $name = trim((string) $validated['name']);
    $email = trim((string) $validated['email']);
    $phone = trim((string) ($validated['phone'] ?? ''));
    $bodyMessage = trim((string) $validated['message']);

    $configuredRecipient = trim((string) (config('mail.contact_to') ?: env('MAIL_CONTACT_TO', '') ?: ''));
    $cmsEmail = $configuredRecipient !== ''
        ? $configuredRecipient
        : trim((string) (ContactDetail::query()->latest('updated_at')->latest('id')->first()?->email ?? ''));
    $toEmail = $cmsEmail !== ''
        ? $cmsEmail
        : trim((string) (config('mail.from.address') ?: config('mail.mailers.smtp.username') ?: ''));

    if ($toEmail === '') {
        Log::error('Contact email recipient is not configured in Laravel mail config or Contact Details.');

        return response()->json([
            'ok' => false,
            'error' => 'Mail service is not configured yet. Please contact us directly by email or phone.',
        ], 500);
    }

    if (in_array((string) config('mail.default'), ['log', 'array'], true)) {
        Log::error('Contact email not sent because MAIL_MAILER is set to ' . config('mail.default'));

        return response()->json([
            'ok' => false,
            'error' => 'Mail transport is not enabled on the server yet (MAIL_MAILER is set to log).',
        ], 500);
    }

    $cleanName = preg_replace('/[\r\n]+/', ' ', $name) ?: 'Website Visitor';
    $cleanService = preg_replace('/[\r\n]+/', ' ', $serviceName);
    $subject = $cleanService !== ''
        ? "New Service Enquiry ({$cleanService}) from {$cleanName}"
        : "New Contact Enquiry from {$cleanName}";
    $escapedService = e($serviceName);
    $escapedName = e($name);
    $escapedEmail = e($email);
    $escapedPhone = e($phone !== '' ? $phone : 'Not provided');
    $escapedMessage = nl2br(e($bodyMessage));

    $serviceTextLine = $serviceName !== '' ? ["Service: {$serviceName}"] : [];
    $textBody = implode("\n", [
        'New enquiry submitted on Optimus Medical Services website.',
        '',
        ...$serviceTextLine,
        "Name: {$name}",
        "Work Email: {$email}",
        'Phone: ' . ($phone !== '' ? $phone : 'Not provided'),
        '',
        'Message:',
        $bodyMessage,
    ]);

    $serviceHtmlRow = $serviceName !== ''
        ? "<tr><td style=\"padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: 600; width: 140px;\">Service</td><td style=\"padding: 8px 12px; border: 1px solid #e2e8f0;\">{$escapedService}</td></tr>"
        : '';

    $htmlBody = <<<HTML
<div style="font-family: Arial, sans-serif; line-height: 1.6; color: #111827; max-width: 600px;">
  <h2 style="margin-bottom: 16px; color: #0f172a;">New Contact Enquiry</h2>
  <p style="margin: 0 0 16px; color: #475569;">
    A visitor submitted the contact form on Optimus Medical Services.
  </p>
  <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
    {$serviceHtmlRow}
    <tr>
      <td style="padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: 600; width: 140px;">Name</td>
      <td style="padding: 8px 12px; border: 1px solid #e2e8f0;">{$escapedName}</td>
    </tr>
    <tr>
      <td style="padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: 600;">Work Email</td>
      <td style="padding: 8px 12px; border: 1px solid #e2e8f0;">{$escapedEmail}</td>
    </tr>
    <tr>
      <td style="padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: 600;">Phone Number</td>
      <td style="padding: 8px 12px; border: 1px solid #e2e8f0;">{$escapedPhone}</td>
    </tr>
  </table>
  <div style="padding: 12px; border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 6px;">
    <div style="font-weight: 600; margin-bottom: 8px;">Verification Requirements</div>
    <div>{$escapedMessage}</div>
  </div>
</div>
HTML;

    try {
        Mail::send([], [], function (Message $mail) use ($toEmail, $email, $name, $subject, $htmlBody, $textBody): void {
            $mail->to($toEmail)
                ->replyTo($email, $name)
                ->subject($subject)
                ->html($htmlBody)
                ->text($textBody);
        });

        return response()->json([
            'ok' => true,
            'message' => 'Thank you for your message. Our team will get back to you shortly.',
        ]);
    } catch (\Throwable $exception) {
        Log::error('Failed to send contact enquiry email.', [
            'message' => $exception->getMessage(),
        ]);

        return response()->json([
            'ok' => false,
            'error' => 'Unable to send your enquiry right now. Please try again later.',
        ], 500);
    }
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
