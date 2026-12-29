<?php

namespace Database\Seeders;

use App\Models\SeoSetting;
use Illuminate\Database\Seeder;

class SeoSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'page_key' => 'home',
                'page_name' => 'Home',
                'meta_title' => 'Optimus Medical Services | Claims Verification & Investigation',
                'meta_description' => 'Established in 2016, Optimus Medical Services specializes in health insurance medical claim investigations, claims verification and investigation services. Serving the health insurance sector with integrity, accuracy, compliance and protection.',
                'meta_keywords' => 'Optimus Medical Services, Health Insurance Claims Investigation, Medical Claims Verification, Cashless Claims Verification, Reimbursement Claims, Insurance Investigation Services, Kerala, India',
                'og_title' => 'Optimus Medical Services | Your Trusted Partner in Claims Verification',
                'og_description' => 'Investigating. Protecting. Delivering Truth. Professional health insurance medical claim investigation and verification services.',
                'canonical_url' => '/',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'about-us',
                'page_name' => 'About Us',
                'meta_title' => 'About Us',
                'meta_description' => 'Established in 2016, Optimus Medical Services specializes in health insurance medical claim investigations across 16+ states in India.',
                'meta_keywords' => 'About Optimus Medical Services, Medical Claims Investigation Team, Kerala, South India',
                'canonical_url' => '/about-us',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'services',
                'page_name' => 'Services',
                'meta_title' => 'Services',
                'meta_description' => 'Comprehensive health insurance medical claim investigation and verification services across India.',
                'meta_keywords' => 'Cashless Claims, Reimbursement Claims, Retail Policy, Group Policy, Personal Accident Policy, Critical Illness Policy, SME Verification',
                'canonical_url' => '/services',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'news-and-updates',
                'page_name' => 'News & Updates',
                'meta_title' => 'News & Updates',
                'meta_description' => 'Perspectives on medical claims, insurance investigation, and the evolving healthcare landscape.',
                'meta_keywords' => 'Medical Claims News, Insurance Investigation Insights, Healthcare Audits',
                'canonical_url' => '/news-and-updates',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'customer-reviews',
                'page_name' => 'Customer Reviews',
                'meta_title' => 'Customer Reviews',
                'meta_description' => 'Hear from insurance partners and TPAs who trust Optimus Medical Services for medical claims verification.',
                'meta_keywords' => 'Optimus Medical Services Reviews, Insurance Partner Testimonials, TPA Feedback',
                'canonical_url' => '/customer-reviews',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'contact',
                'page_name' => 'Contact Us',
                'meta_title' => 'Contact Us',
                'meta_description' => 'Connect with Optimus Medical Services in Kochi, Kerala for health insurance claims investigation and verification.',
                'meta_keywords' => 'Contact Optimus Medical Services, Kochi Office, Claims Verification Enquiry',
                'canonical_url' => '/contact',
                'robots' => 'index, follow',
            ],
        ];

        foreach ($pages as $page) {
            SeoSetting::query()->updateOrCreate(
                ['page_key' => $page['page_key']],
                $page,
            );
        }
    }
}
