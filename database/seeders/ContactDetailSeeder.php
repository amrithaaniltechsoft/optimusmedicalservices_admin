<?php

namespace Database\Seeders;

use App\Models\ContactDetail;
use Illuminate\Database\Seeder;

class ContactDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (ContactDetail::query()->exists()) {
            return;
        }

        ContactDetail::query()->create([
            'eyebrow' => 'Contact details',
            'heading' => 'Reach our team directly',
            'description' => 'Available 24/7 for health insurance claims investigation and verification enquiries across India.',
            'address' => 'X7GX+487, Jawahar Nagar, Kadavanthra, Kochi, Ernakulam, Kerala 682020',
            'phone' => '075599 04333 (Available 24/7)',
            'phone_href' => 'tel:07559904333',
            'email' => 'info@optimusmedicalservices.com',
            'office_image' => 'contact/contact-office.jpg',
            'office_image_alt' => 'Optimus Medical Services Kochi office',
        ]);
    }
}
