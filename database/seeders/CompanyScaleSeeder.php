<?php

namespace Database\Seeders;

use App\Models\CompanyScale;
use Illuminate\Database\Seeder;

class CompanyScaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (CompanyScale::query()->exists()) {
            return;
        }

        CompanyScale::query()->create([
            'eyebrow' => 'Growing with purpose',
            'title' => 'Scaling up with purpose and vision.',
            'description' => 'In our early years, our operations were confined to Kerala. However, within just two years, our proficiency and innovative methodologies attracted the attention of insurance companies, prompting invitations to extend our services to Tamil Nadu, Karnataka, Andhra Pradesh, and Telangana.',
            'button_label' => 'Learn more about us',
            'stats' => [
                ['target' => 2016, 'suffix' => '', 'label' => 'Founding year'],
                ['target' => 29, 'suffix' => '', 'label' => 'Insurance partnerships'],
                ['target' => 16, 'suffix' => '', 'label' => 'States covered · Decade of experience'],
                ['target' => 35, 'suffix' => '', 'label' => 'Professional doctors'],
            ],
        ]);
    }
}
