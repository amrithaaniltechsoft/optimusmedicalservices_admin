<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'slug' => 'insurance-and-claims-management',
                'number' => '01',
                'title' => 'Insurance & Claims Management',
                'short_description' => 'End-to-end verification and support across cashless, reimbursement, PA, CI, MACT, travel, SME, life, and international claims.',
                'overview_heading' => 'Insurance & Claims Management',
                'overview' => 'We provide comprehensive insurance support and claims management services to insurance companies and corporate organisations across retail, group, and specialty portfolios.',
                'image' => 'services/service-default.png',
                'highlights_heading' => 'Services Included',
                'highlights' => [
                    'Cashless Insurance Claims',
                    'Reimbursement Claims',
                    'Personal Accident (PA) Insurance',
                    'Critical Illness (CI) Insurance',
                    'Motor Accident Claims Tribunal (MACT) Support',
                    'Travel Insurance',
                    'SME Insurance',
                    'Life Insurance',
                    'International Claims Management',
                ],
                'process' => [],
            ],
            [
                'slug' => 'data-analytics-and-fraud-investigation',
                'number' => '02',
                'title' => 'Data Analytics & Fraud Investigation',
                'short_description' => 'Actionable claims intelligence, trend detection, regional and nexus-wise fraud analysis, and data-driven solutions.',
                'overview_heading' => 'Data Analytics & Fraud Investigation',
                'overview' => 'Our analytics and fraud investigation practice uncovers high claim ratio anomalies, emerging fraud trends, geographic hotspots, and organised claim networks.',
                'image' => 'services/service-default.png',
                'highlights_heading' => 'Services Included',
                'highlights' => [
                    'High Claim Ratio Analysis',
                    'Claims Data Analysis',
                    'Fraud Trend Analysis',
                    'Location-Wise Fraud Analysis',
                    'Nexus-Wise Fraud Analysis',
                    'Data-Driven Recommendations & Solutions',
                ],
                'process' => [],
            ],
            [
                'slug' => 'specialised-investigation-and-quality-assurance',
                'number' => '03',
                'title' => 'Specialised Investigation & Quality Assurance',
                'short_description' => 'Case reinvestigations, internal vigilance, agency coordination, quality checks, and investigation process audits.',
                'overview_heading' => 'Specialised Investigation & Quality Assurance',
                'overview' => 'Dedicated specialised investigation and quality assurance frameworks ensuring accuracy, compliance, and independent oversight across every stage.',
                'image' => 'services/service-default.png',
                'highlights_heading' => 'Services Included',
                'highlights' => [
                    'Reinvestigation of Cases',
                    'Internal Fraud & Vigilance Services',
                    'Investigation Agency Coordination',
                    'Investigation Quality Check',
                    'Investigation Process Audit',
                ],
                'process' => [],
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service,
            );
        }
    }
}
