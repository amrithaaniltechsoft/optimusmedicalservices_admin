<?php

namespace Database\Seeders;

use App\Models\CustomerReview;
use Illuminate\Database\Seeder;

class CustomerReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            [
                'person' => 'Rajesh Nair',
                'company' => 'Star Health Insurance',
                'rating' => 5,
                'quote' => 'Optimus Medical Service has significantly improved our claim processing efficiency. Their detailed verification services have reduced fraudulent claims, saving us both time and money.',
            ],
            [
                'person' => 'Priya Menon',
                'company' => 'HDFC ERGO General Insurance',
                'rating' => 5,
                'quote' => 'We have been working with Optimus for years, and their commitment to accuracy and transparency is unparalleled. They always ensure timely verification of claims.',
            ],
            [
                'person' => 'Arun Kumar',
                'company' => 'ICICI Lombard',
                'rating' => 5,
                'quote' => 'Optimus Medical Service Pvt. Ltd. has been a game-changer for our insurance business. Their verification solutions have enhanced our customer trust and streamlined our operations.',
            ],
            [
                'person' => 'Deepa Krishnan',
                'company' => 'Care Health Insurance',
                'rating' => 5,
                'quote' => 'Their field investigators and medical panel provide thorough, well-documented reports that help our claims team settle genuine cases faster.',
            ],
            [
                'person' => 'Vikram Reddy',
                'company' => 'Niva Bupa Health',
                'rating' => 5,
                'quote' => 'Consistent turnaround times and clear clinical audits make Optimus our go-to partner for complex cashless and reimbursement verifications.',
            ],
            [
                'person' => 'Meera Thomas',
                'company' => 'Bajaj Allianz',
                'rating' => 5,
                'quote' => 'From retail policies to group corporate claims, their attention to detail and compliance standards have been exemplary across South India.',
            ],
            [
                'person' => 'Suresh Iyer',
                'company' => 'Tata AIG General Insurance',
                'rating' => 5,
                'quote' => 'Optimus consistently delivers well-structured, evidence-backed reports that help us resolve high-value cashless claims with complete confidence.',
            ],
            [
                'person' => 'Ananya Verma',
                'company' => 'ManipalCigna Health',
                'rating' => 5,
                'quote' => 'Their medical panel\'s clinical acumen and fast turnaround have made a measurable difference in our pre-authorization verification workflow.',
            ],
            [
                'person' => 'Karthik Subramanian',
                'company' => 'Aditya Birla Health',
                'rating' => 5,
                'quote' => 'Reliable ground verification even in tier-2 and tier-3 towns. Their field team is thorough, professional, and always on schedule.',
            ],
            [
                'person' => 'Neha Kulkarni',
                'company' => 'SBI General Insurance',
                'rating' => 5,
                'quote' => 'Their bill verification audits catch billing discrepancies early, protecting both our policyholders and our loss ratios.',
            ],
            [
                'person' => 'Rohan Deshmukh',
                'company' => 'Reliance General Insurance',
                'rating' => 5,
                'quote' => 'For critical illness and personal accident claims, Optimus provides clear, defensible dossiers that stand up to every compliance check.',
            ],
            [
                'person' => 'Lakshmi Pillai',
                'company' => 'Cholamandalam MS',
                'rating' => 5,
                'quote' => 'A dependable partner for SME and group policy verifications across multiple states—consistent quality and transparent communication.',
            ],
        ];

        foreach ($reviews as $review) {
            CustomerReview::updateOrCreate(
                [
                    'person' => $review['person'],
                    'company' => $review['company'],
                ],
                $review,
            );
        }
    }
}
