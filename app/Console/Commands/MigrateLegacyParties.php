<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateLegacyParties extends Command
{

    protected $signature = 'migrate:legacy-parties';
    protected $description = 'Migrate parties from legacy database';

    public function handle()
    {
        // Truncate OUTSIDE transaction
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('parties')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Use chunk to process 500 records at a time
        DB::connection('legacy')
            ->table('party')
            ->orderBy('PartyID')
            ->chunk(500, function ($oldParties) {
                // Insert in batch
                $insertData = [];

                foreach ($oldParties as $oldParty) {
                    $insertData[] = [
                        'id'                => $oldParty->PartyID,
                        'party_type'        => 'customer',
                        'type'              => 'business',
                        'business_name'     => null,
                        'contact_person'    => null,
                        'prefix'            => null,
                        'first_name'        => $oldParty->PartyName ?? null,
                        'middle_name'       => null,
                        'last_name'         => null,
                        'mobile'            => $oldParty->Mobile ?? null,
                        'alternate_number'  => null,
                        'landline'          => null,
                        'email'             => $oldParty->Email ?? null,
                        'tax_number'        => $oldParty->TRN ?? null,
                        'pay_term_type'     => null,
                        'credit_limit'      => null,
                        'opening_balance'   => 0.0000,
                        'address_line_1'    => $oldParty->Address ?? null,
                        'address_line_2'    => null,
                        'city'              => $oldParty->City ?? null,
                        'state'             => null,
                        'country'           => null,
                        'zip_code'          => null,
                        'shipping_address'  => null,
                        'is_active'         => 1,
                        'is_default'        => 0,
                        'branch_id'         => null,
                        'business_id'       => null,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];
                }

                // Insert batch into new database
                DB::table('parties')->insert($insertData);
            });

        $this->info('Legacy parties migrated successfully.');
        return Command::SUCCESS;
    }
}
