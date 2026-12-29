<?php

namespace Database\Seeders;

use App\Models\ContactBanner;
use Illuminate\Database\Seeder;

class ContactBannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (ContactBanner::query()->exists()) {
            return;
        }

        ContactBanner::query()->create([
            'eyebrow' => "Let's start a conversation",
            'heading' => 'Get answers to all your questions.',
            'description' => 'Connect with our team to discuss your medical claims investigation and verification requirements.',
            'button_label' => "Let's connect",
            'button_href' => 'tel:07559904333',
            'image' => 'cta/c1.png',
            'image_alt' => 'Connect with Optimus Medical Services',
        ]);
    }
}
