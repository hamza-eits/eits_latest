<?php

namespace Database\Seeders\startups;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CustomerTermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('customer_terms')->insert([
            [
                'name' => 'General',
                'description' => "<b>Scope of Work:</b>
                    <ol>
                        <li>Supply and installation of 4 MP Hikvision.</li>
                    </ol>
                    <b>Exclusion:</b>
                    <ol>
                        <li>Any approval or NOC from any Local Authorities or Government.</li>
                        <li>Any extra items not mentioned in the contract (Cable termination, civil works).</li>
                    </ol>
                    <b>Terms & Conditions:</b>
                    <ol>
                        <li>Amount in AED:
                            <ul>
                                <li>50% Advance (Non-Refundable).</li>
                                <li>30% upon Materials Delivery.</li>
                                <li>20% upon Completion.</li>
                            </ul>
                        </li>
                        <li>Quotation valid for 20 days from date of submission.</li>
                        <li>Any additional work which is not mentioned in this quote will be charged as a variation.</li>
                        <li>All active devices supplied by EIS are subject to a One-year Warranty for any hardware defects. Physical damage is not covered under warranty (water damage as well).</li>
                        <li>Any damage caused to hardware by electric shutdown or excess voltage is not covered under warranty.</li>
                    </ol>",
                'is_active' => 1,
            ],
            [
                'name' => 'Software',
                'description' => "<b>Scope of Work</b>
                   
                    <ul>
                        <li>Cloud-based POS software will be provided for the restaurant.</li>
                        <li>Training will be provided.</li>
                        <li>Installation of software for the restaurant.</li>
                    </ul>

                    <b>Terms & Conditions</b>
                    <ul>
                        <li>Payment: 100% upon agreement.</li>
                        <li>Quotation valid for limited time.</li>
                        <li>POS machine has 2 years warranty, printer and barcode scanner has 1 year warranty each.</li>
                        <li>Any additional work or item which is not mentioned in this quote, will be charged as variation.</li>
                    </ul>",
                'is_active' => 1,
            ],
        ]);
    }
}
