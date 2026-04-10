<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Crm\CustomerTerms;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use League\CommonMark\Extension\CommonMark\Node\Inline\Strong;

class CustomerTermsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CustomerTerms::truncate();
        CustomerTerms::insert([
            [
                'name' => 'IT General',
    'description' => '
    <p><strong>Scope of Work:</strong></p>
    <ul>
        <li>Supply and installation of 4 MP Hikvision.</li>
    </ul>

    <p><strong>Exclusion:</strong></p>
    <ul>
        <li>Any approval or NOC from any Local Authorities or Government.</li>
        <li>Any extra items not mentioned in the contract (Cable termination, civil works).</li>
    </ul>

    <p><strong>Terms &amp; Conditions:</strong></p>
    <p><strong>Amount in AED:</strong></p>
    <ul>
        <li>50% Advance (Non-Refundable).</li>
        <li>30% upon Materials Delivery.</li>
        <li>20% upon Completion.</li>
        <li>Quotation valid for 20 days from date of submission.</li>
        <li>Any additional work which is not mentioned in this quote will be charged as a variation.</li>
        <li>All active devices supplied by EIS are subject to a One-year Warranty for any hardware defects.</li>
        <li>Physical damage is not covered under warranty (water damage as well).</li>
        <li>Any damage caused to hardware by electric shutdown or excess voltage is not covered under warranty.</li>
    </ul>
    ',
    'is_active' => 1,
            ],
            [
                'name' => 'Software',
                'description' => '
                    <p><strong>Scope of Work:</strong></p>
                    <ul>
                        <li>Cloud-based POS software will be provided for the restaurant.</li>
                        <li>Training will be provided.</li>
                        <li>Installation of software for the restaurant.</li>
                    </ul>

                    <p><strong>Terms &amp; Conditions:</strong></p>
                    <ul>
                        <li><strong>Payment:</strong> 100% upon agreement.</li>
                        <li>Quotation valid for limited time.</li>
                        <li>POS machine has 2 years warranty, printer and barcode scanner has 1 year warranty each.</li>
                        <li>Any additional work or item which is not mentioned in this quote will be charged as variation.</li>
                    </ul>',
                'is_active' => 1,
            ],
            [
                'name' => 'Web Development',
                'description' => '<p><strong>Terms &amp; Conditions:</strong></p>
                    <ul>
                        <li><strong>Payment:</strong> 50% in advance, 50% upon completion</li>
                        <li>Any additional work or item which is not mentioned in this quote will be charged as variation.</li>
                        <li>Unlimited storage and user.</li>
                    </ul>
                    <p><strong>Above quotation approved</strong></p>',
                'is_active' => 1,
            ],
        ]);
    }
}
