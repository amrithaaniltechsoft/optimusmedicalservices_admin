<?php

namespace Database\Seeders;

use App\Models\OptimusStory;
use Illuminate\Database\Seeder;

class OptimusStorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (OptimusStory::query()->exists()) {
            return;
        }

        OptimusStory::query()->create([
            'eyebrow' => 'The Optimus story',
            'title' => 'Investigating. Protecting. Delivering Truth.',
            'description' => 'Established in 2016, Optimus Medical Services embarked on its journey in Kerala, specializing in health insurance medical claim investigations. Initially serving just two Third-Party Administrators (TPAs), we quickly honed our expertise by deploying a team of highly trained doctors and field personnel. This strategic approach allowed us to excel in our domain and expand our clientele within the health insurance sector.',
            'image_1' => 'about/a1.png',
            'image_2' => 'about/a2.png',
            'image_3' => 'about/a3.png',
            'foundation_year' => '2016',
            'foundation_title' => 'Our foundation',
            'foundation_subtitle' => 'Built on trust and expertise',
            'values' => [
                'Integrity',
                'Compliance',
                'Accuracy',
                'Detection',
                'Verification',
                'Protection',
            ],
        ]);
    }
}
