<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! User::query()->where('email', 'admin@optimusmedicalservices.com')->exists() && ! User::query()->exists()) {
            User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@optimusmedicalservices.com',
            ]);
        }

        $this->call([
            ServiceSeeder::class,
            NewsEventSeeder::class,
            CustomerReviewSeeder::class,
            BannerImageSeeder::class,
            OptimusStorySeeder::class,
            CompanyScaleSeeder::class,
            TrustStripSeeder::class,
            ContactBannerSeeder::class,
            AboutPillarSeeder::class,
            ContactDetailSeeder::class,
            PageHeroSeeder::class,
            SeoSettingSeeder::class,
        ]);
    }
}
