<?php

namespace Database\Seeders;

use App\Models\Startup\Party;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Party::where('party_type', 'supplier')->delete();

        $suppliers = [
            [
                'business_name' => 'AMH',
                'tax_number' => '100000797979798',
                'city' => 'Dubai',
                'mobile' => '7823792749274',
            ],
            [
                'business_name' => 'Astro',
            ],
            [
                'business_name' => 'CNC Team',
            ],
            [
                'business_name' => 'VVp Facility',
            ],
            [
                'business_name' => 'Wady Kashmir',
            ],
            [
                'business_name' => 'Blue Genie',
            ],
            [
                'business_name' => 'Best cleaning',
            ],
            [
                'business_name' => 'Al Sayyad',
            ],
            [
                'business_name' => 'Extrashine',
            ],
            [
                'business_name' => 'ES',
            ],
            [
                'business_name' => 'Zahrat',
            ],
            [
                'business_name' => 'NK Cleaning',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Party::create([
                'party_type'    => 'supplier',
                'type'          => 'supplier',

                'business_name' => $supplier['business_name'],
                'mobile'        => $supplier['mobile'] ?? null,
                'tax_number'    => $supplier['tax_number'] ?? null,
                'city'          => $supplier['city'] ?? null,

                'is_active'     => 1,
                'is_default'    => 0,

                'created_by'    => 1,
                'updated_by'    => 1,
                'branch_id'     => 1,
                'business_id'   => 1,
            ]);
        }
    }
}
