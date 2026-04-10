<?php

namespace Database\Seeders\Startups;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Insert parties
        DB::table('parties')->insert([
            [
                'type' => 'business',
                'party_type' => 'supplier',
                'business_name' => 'Test Supplier',
                'contact_person' => 'Test Supplier',
                'first_name' => 'Test',
                'last_name' => 'Supplier',
                'mobile' => '+1-555-0101',
                'email' => 'test.supplier@test.com',
                'tax_number' => 'TAX123456789',
                'opening_balance' => 0.00,
                'credit_limit' => 50000.00,
                'address_line_1' => '123 Business Street',
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'USA',
                'zip_code' => '10001',
                'is_active' => 1,
                'is_default' => 0,
                'created_by' => 1,
                'branch_id' => 1,
                'business_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'business',
                'party_type' => 'customer',
                'business_name' => 'Test Customer',
                'contact_person' => 'Test Customer',
                'first_name' => 'Test',
                'last_name' => 'Customer',
                'mobile' => '+1-555-0201',
                'email' => 'test.customer@test.com',
                'tax_number' => 'CUST123456789',
                'opening_balance' => 0.00,
                'credit_limit' => 100000.00,
                'address_line_1' => '100 Corporate Plaza',
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'USA',
                'zip_code' => '10002',
                'is_active' => 1,
                'is_default' => 0,
                'created_by' => 1,
                'branch_id' => 1,
                'business_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Get the inserted party IDs to create party_warehouses
        $partyIds = DB::table('parties')->pluck('id')->toArray();

        // Create party_warehouse records for each party
        $partyWarehouses = [];
        foreach ($partyIds as $partyId) {
            $partyWarehouses[] = [
                'party_id' => $partyId,
                'name' => 'Main Warehouse',
                'location' => 'Primary Location',
                'city' => 'New York',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert party_warehouses
        DB::table('party_warehouses')->insert($partyWarehouses);
    }
}
