<?php

namespace Database\Seeders;

use App\Models\NewsEvent;
use Illuminate\Database\Seeder;

class NewsEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'unmasking-insurance-fraud-healthcare-systems',
                'title' => 'Unmasking Insurance Fraud: How Investigation Agencies Safeguard Healthcare Systems',
                'published_date' => '2021-08-27',
                'category' => 'Insurance Investigation',
                'image' => 'news-events/insurance-investigation.jpg',
                'excerpt' => 'How structured medical claim investigations protect insurers, TPAs, and genuine policyholders from rising healthcare fraud.',
                'paragraphs' => [
                    'Health insurance fraud places a significant financial burden on insurers and ultimately drives up premiums for honest policyholders. From fabricated hospitalizations to inflated billing, detecting anomalies requires both clinical expertise and on-ground verification.',
                    'Independent investigation agencies bridge the gap between raw claim paperwork and clinical reality. By deploying trained medical doctors alongside experienced field investigators, insurers gain objective, evidence-backed clarity before releasing payouts.',
                ],
                'key_takeaways' => [
                    'Early claim triage reduces fraudulent leakage without delaying genuine settlements.',
                    'Doctor-led clinical audits validate treatment necessity against standard protocols.',
                    'On-ground hospital and claimant verification uncovers discrepancies invisible on paper.',
                ],
            ],
            [
                'slug' => 'red-flags-in-medical-claims',
                'title' => 'Red Flags in Medical Claims: Key Warning Signs Investigators Look For',
                'published_date' => '2021-08-27',
                'category' => 'Medical Claims',
                'image' => 'news-events/medical-claims.jpg',
                'excerpt' => 'Common documentation, billing, and clinical inconsistencies that signal the need for deeper claim verification.',
                'paragraphs' => [
                    'Experienced claim investigators look beyond surface-level invoices to spot subtle patterns—such as mismatched admission dates, repetitive diagnostic codes, or unusually high consumable charges.',
                    'Identifying these red flags early allows claims teams to route high-risk cases for targeted verification while fast-tracking clean, legitimate claims.',
                ],
                'key_takeaways' => [
                    'Inconsistent indoor case papers (ICP) and discharge summaries.',
                    'Unexplained spikes in pharmacy, implant, or room-rent billing.',
                    'Mid-term policy endorsements followed closely by high-value claims.',
                ],
            ],
            [
                'slug' => 'role-of-technology-in-medical-investigations',
                'title' => 'The Role of Technology in Medical Insurance Investigations',
                'published_date' => '2021-08-27',
                'category' => 'Healthcare Technology',
                'image' => 'news-events/healthcare-technology.jpg',
                'excerpt' => 'Digital case management, geo-tagged field reporting, and clinical analytics are transforming claim verification speed.',
                'paragraphs' => [
                    'Modern medical claim investigation combines human clinical judgment with digital workflow tools. Real-time case tracking, structured evidence capture, and automated tariff checks dramatically reduce turnaround times.',
                    'By standardizing how field findings and medical opinions are documented, insurers receive consistent, audit-ready reports across every region.',
                ],
                'key_takeaways' => [
                    'Faster turnaround times through digital case routing.',
                    'Geo-tagged, timestamped field verification evidence.',
                    'Consistent reporting formats for TPA and insurer adjudication.',
                ],
            ],
            [
                'slug' => 'clinical-documentation-audits',
                'title' => 'Clinical Documentation Audits: Ensuring Fair & Accurate Claim Settlements',
                'published_date' => '2021-09-14',
                'category' => 'Claim Audits',
                'image' => 'news-events/claim-audits.jpg',
                'excerpt' => 'Why thorough indoor case paper and diagnostic audits are essential for accurate health insurance settlements.',
                'paragraphs' => [
                    'A fair claim settlement depends on complete, accurate clinical documentation. Clinical documentation audits verify that the billed procedures, length of stay, and medications align with the patient\'s actual clinical course.',
                    'Our panel of 30–35 doctors reviews each file objectively, ensuring both regulatory compliance and fair treatment for policyholders.',
                ],
                'key_takeaways' => [
                    'Alignment between diagnosis, treatment plan, and final invoice.',
                    'Verification of lab, imaging, and pathology authenticity.',
                    'Clear distinction between payable and non-payable items.',
                ],
            ],
            [
                'slug' => 'cashless-claim-verification-best-practices',
                'title' => 'Cashless Claim Verification: Balancing Speed with Clinical Accuracy',
                'published_date' => '2021-10-02',
                'category' => 'Cashless Claims',
                'image' => 'news-events/cashless-claims.jpg',
                'excerpt' => 'How rapid pre-authorization checks keep hospital discharges smooth while preventing billing anomalies.',
                'paragraphs' => [
                    'Cashless hospitalizations require quick decisions so patients are not delayed at discharge. Rapid, structured verification during the hospital stay ensures all clinical and tariff checks are completed on time.',
                ],
                'key_takeaways' => [
                    'Same-day hospital visit and admission confirmation.',
                    'Real-time tariff and package rate validation.',
                    'Smooth discharge coordination for genuine policyholders.',
                ],
            ],
            [
                'slug' => 'preventing-ghost-employees-sme-policies',
                'title' => 'Preventing Ghost Enrollments in SME Group Health Insurance',
                'published_date' => '2021-10-18',
                'category' => 'SME Verification',
                'image' => 'news-events/sme-verification.jpg',
                'excerpt' => 'Validating business existence and employee muster rolls to protect group health portfolios.',
                'paragraphs' => [
                    'SME group policies can be targeted by fictitious enrollments. Verifying physical business premises, GST registrations, and payroll records protects insurers from non-genuine group claims.',
                ],
                'key_takeaways' => [
                    'Physical premise and registration verification.',
                    'Attendance and payroll cross-checking for claimants.',
                    'Early detection of suspicious mid-term additions.',
                ],
            ],
            [
                'slug' => 'critical-illness-claims-clinical-criteria',
                'title' => 'Evaluating Critical Illness Claims Against Policy Clinical Criteria',
                'published_date' => '2021-11-05',
                'category' => 'Critical Illness',
                'image' => 'news-events/insurance-investigation.jpg',
                'excerpt' => 'Why specialist physician review is vital for oncology, cardiac, and neurological lump-sum claims.',
                'paragraphs' => [
                    'Critical Illness policies rely on precise clinical definitions. Specialist doctors verify histopathology, imaging, and severity thresholds to ensure accurate lump-sum payouts.',
                ],
                'key_takeaways' => [
                    'Direct authentication of biopsy and pathology reports.',
                    'Pre-policy medical history and nondisclosure review.',
                    'Objective physician sign-off on policy criteria.',
                ],
            ],
            [
                'slug' => 'personal-accident-claim-investigations',
                'title' => 'Reconstructing Timelines in Personal Accident Claim Investigations',
                'published_date' => '2021-11-21',
                'category' => 'Personal Accident',
                'image' => 'news-events/personal-accident.jpg',
                'excerpt' => 'Corroborating police records, MLC entries, and clinical disability assessments for accurate settlements.',
                'paragraphs' => [
                    'Personal accident claims require careful correlation between legal records—such as FIRs and MLC registers—and medical causation.',
                ],
                'key_takeaways' => [
                    'FIR, panchnama, and MLC register verification.',
                    'On-ground witness and employer inquiries.',
                    'Clinical validation of disability certificates.',
                ],
            ],
            [
                'slug' => 'hospital-bill-reconciliation-guide',
                'title' => 'Hospital Bill Reconciliation: Identifying Non-Payables & Overbilling',
                'published_date' => '2021-12-09',
                'category' => 'Bill Verification',
                'image' => 'news-events/medical-claims.jpg',
                'excerpt' => 'A line-by-line approach to auditing hospital invoices, implants, and pharmacy bills.',
                'paragraphs' => [
                    'Granular bill verification helps insurers eliminate duplicate charges, unbundled package items, and non-payable consumables.',
                ],
                'key_takeaways' => [
                    'Implant sticker and pharmacy batch verification.',
                    'Compliance with GIPSA/PPN and network tariff cards.',
                    'Clear itemized breakdown for claims processors.',
                ],
            ],
            [
                'slug' => 'pre-existing-disease-verification-standards',
                'title' => 'Pre-Existing Disease (PED) Verification: Ethical & Clinical Standards',
                'published_date' => '2022-01-14',
                'category' => 'Retail Policy',
                'image' => 'news-events/healthcare-technology.jpg',
                'excerpt' => 'Conducting fair, evidence-based medical history checks while respecting patient privacy.',
                'paragraphs' => [
                    'Establishing whether a condition pre-dated policy inception requires objective clinical evidence rather than assumption.',
                ],
                'key_takeaways' => [
                    'Proposal form vs. prior consultation record review.',
                    'Strict adherence to regulatory waiting-period rules.',
                    'Unbiased, documented medical findings.',
                ],
            ],
            [
                'slug' => 'expanding-claim-verification-across-16-states',
                'title' => 'Expanding Reliable Claim Verification Across 16+ Indian States',
                'published_date' => '2022-02-03',
                'category' => 'Company News',
                'image' => 'news-events/claim-audits.jpg',
                'excerpt' => 'How Optimus scaled from Kerala to 29 insurance partnerships with 150–200 field investigators.',
                'paragraphs' => [
                    'Since 2016, Optimus Medical Services has grown from serving two TPAs in Kerala to supporting 29 insurance partnerships across 16+ states.',
                ],
                'key_takeaways' => [
                    '30–35 proficient doctors on the clinical panel.',
                    '150–200 trained field investigators nationwide.',
                    'Consistent quality and compliance across regions.',
                ],
            ],
            [
                'slug' => 'day-care-procedure-claim-audits',
                'title' => 'Auditing Day-Care Procedure Claims in Modern Health Insurance',
                'published_date' => '2022-02-22',
                'category' => 'Medical Claims',
                'image' => 'news-events/medical-claims.jpg',
                'excerpt' => 'Verifying minimally invasive and day-care treatments against policy schedules.',
                'paragraphs' => [
                    'With advances in minimally invasive surgery, day-care claims have grown rapidly. Our team verifies procedure notes and OT logs to confirm eligibility.',
                ],
                'key_takeaways' => [
                    'OT notes and anesthesia record verification.',
                    'Confirmation of listed day-care procedure codes.',
                    'Fast turnaround for outpatient surgical claims.',
                ],
            ],
            [
                'slug' => 'pharmacy-and-diagnostic-authenticity-checks',
                'title' => 'Pharmacy & Diagnostic Authenticity: Protecting Claim Integrity',
                'published_date' => '2022-03-11',
                'category' => 'Claim Audits',
                'image' => 'news-events/claim-audits.jpg',
                'excerpt' => 'Direct verification with diagnostic centers and pharmacies to prevent fabricated billing.',
                'paragraphs' => [
                    'Cross-checking lab reports, GST invoice numbers, and pharmacy dispensing records ensures every rupee claimed reflects genuine medical care.',
                ],
                'key_takeaways' => [
                    'Direct lab and imaging center confirmation.',
                    'GST and batch-number invoice validation.',
                    'Elimination of duplicate or altered bills.',
                ],
            ],
            [
                'slug' => 'building-trust-between-insurers-and-hospitals',
                'title' => 'Building Transparent Partnerships Between Insurers and Hospitals',
                'published_date' => '2022-03-29',
                'category' => 'Healthcare Ecosystem',
                'image' => 'news-events/personal-accident.jpg',
                'excerpt' => 'How objective, respectful claim verification strengthens trust across the healthcare ecosystem.',
                'paragraphs' => [
                    'Transparent verification benefits everyone: insurers prevent leakage, hospitals receive timely settlements, and genuine policyholders get faster care.',
                ],
                'key_takeaways' => [
                    'Respectful, non-intrusive hospital coordination.',
                    'Clear communication of clinical documentation needs.',
                    'Long-term trust across 29 insurance partnerships.',
                ],
            ],
        ];

        foreach ($articles as $article) {
            NewsEvent::updateOrCreate(
                ['slug' => $article['slug']],
                array_merge($article, ['is_published' => true]),
            );
        }
    }
}
