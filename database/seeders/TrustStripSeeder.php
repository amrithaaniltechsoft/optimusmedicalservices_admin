<?php

namespace Database\Seeders;

use App\Models\TrustStrip;
use Illuminate\Database\Seeder;

class TrustStripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (TrustStrip::query()->exists()) {
            return;
        }

        TrustStrip::query()->create([
            'heading' => 'Behind every valid claim is a trusted investigation.',
            'image' => 'banners/trust-strip.png',
            'image_alt' => 'Medical investigation team across South India',
            'card_1_title' => 'Our greatest asset',
            'card_1_description' => 'Our workforce consists of 30 to 35 proficient doctors and 150 to 200 field investigators.',
            'card_2_title' => 'Strengthening trust across South India',
            'card_2_description' => 'Our services now extend across Tamil Nadu, Karnataka, Andhra Pradesh, and Telangana.',
        ]);
    }
}
