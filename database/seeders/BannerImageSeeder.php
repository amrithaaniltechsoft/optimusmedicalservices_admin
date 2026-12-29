<?php

namespace Database\Seeders;

use App\Models\BannerImage;
use Illuminate\Database\Seeder;

class BannerImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (BannerImage::query()->exists()) {
            return;
        }

        BannerImage::query()->create([
            'title' => 'Home Banner',
            'kicker' => 'Optimus Medical Services',
            'heading' => 'Your Trusted Partner in Claims Verification.',
            'description' => 'Investigating. Protecting. Delivering Truth. We specialize in health insurance medical claim investigations, bringing accuracy, integrity and transparency to every verification.',
            'image' => 'banners/home-banner.png',
            'alt_text' => 'Medical claims verification and healthcare investigation',
            'is_active' => true,
        ]);
    }
}
