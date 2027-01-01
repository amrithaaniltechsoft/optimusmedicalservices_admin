<?php

namespace Database\Seeders;

use App\Models\PageHero;
use Illuminate\Database\Seeder;

class PageHeroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $heroes = [
            [
                'page_key' => 'about-us',
                'page_name' => 'About Us',
                'eyebrow' => 'The Optimus story',
                'title' => 'Investigating. Protecting. Delivering Truth.',
                'description' => 'Established in 2016 in Kerala, Optimus Medical Services has grown into a trusted partner for health insurance medical claim investigations and verification across India.',
                'image' => 'hero/about-hero.jpg',
            ],
            [
                'page_key' => 'services',
                'page_name' => 'Services',
                'eyebrow' => 'Our expertise',
                'title' => 'Precision in every claim. Confidence in every decision.',
                'description' => 'Thorough medical claim investigation and verification solutions tailored for insurers, TPAs, and corporate health plans.',
                'image' => 'hero/services-hero.jpg',
            ],
            [
                'page_key' => 'news-and-updates',
                'page_name' => 'News & Updates',
                'eyebrow' => 'Knowledge and insights',
                'title' => 'News & Achievements',
                'description' => 'Perspectives on medical claims, insurance investigation, and the evolving healthcare landscape.',
                'image' => 'hero/news-hero.jpg',
            ],
            [
                'page_key' => 'customer-reviews',
                'page_name' => 'Customer Reviews',
                'eyebrow' => 'Client experiences',
                'title' => 'Hear from those who trust us.',
                'description' => 'Discover how Optimus Medical Insurance Investigation Services has delivered reliability, accuracy, and peace of mind to our valued clients.',
                'image' => 'hero/reviews-hero.jpg',
            ],
            [
                'page_key' => 'contact',
                'page_name' => 'Contact Us',
                'eyebrow' => 'Get in touch',
                'title' => "Let's start a conversation.",
                'description' => 'Connect with our team to discuss your medical claims investigation and verification requirements.',
                'image' => 'hero/contact-hero.jpg',
            ],
        ];

        foreach ($heroes as $hero) {
            PageHero::query()->updateOrCreate(
                ['page_key' => $hero['page_key']],
                $hero,
            );
        }
    }
}
