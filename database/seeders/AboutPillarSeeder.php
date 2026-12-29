<?php

namespace Database\Seeders;

use App\Models\AboutPillar;
use Illuminate\Database\Seeder;

class AboutPillarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (AboutPillar::query()->exists()) {
            return;
        }

        AboutPillar::query()->create([
            'section_title' => 'About Us Pillars',
            'pillars' => [
                [
                    'title' => 'Integrity & Compliance',
                    'description' => 'Every investigation follows strict regulatory, clinical, and ethical standards so insurers and policyholders receive unbiased, verifiable facts.',
                ],
                [
                    'title' => 'Medical Panel & Field Network',
                    'description' => 'Our 30–35 proficient doctors and 150–200 field investigators collaborate to validate hospital records, treatment protocols, and claimant history.',
                ],
                [
                    'title' => 'Pan-India Reach',
                    'description' => 'From our roots in Kerala, we have expanded to 29 insurance partnerships and coverage across 16+ states with a decade of domain experience.',
                ],
            ],
        ]);
    }
}
