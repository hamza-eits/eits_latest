<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MigrateLegacyUsers extends Command
{

    protected $signature = 'legacy:migrate-users';
    protected $description = 'Migrate users from legacy database';

    public function handle()
    {
        // Truncate OUTSIDE transaction
        DB::table('users')->truncate();

        DB::transaction(function () {

            $oldUsers = DB::connection('legacy')
                ->table('user')
                ->orderBy('id')
                ->get();

            foreach ($oldUsers as $oldUser) {

                // Map old UserType to new type
                switch (strtolower($oldUser->UserType)) {
                    case 'admin':
                        $type = 'admin';
                        break;
                    case 'agent':
                        $type = 'agent';
                        break;
                    default:
                        $type = 'admin';
                }

                // Migrate each user to the new database
                DB::table('users')->insert([
                    'id'                => $oldUser->id,
                    'name'              => $oldUser->name,
                    'mobile_no'         => null,
                    'email'             => $oldUser->Email,
                    'type'              => $type,
                    'email_verified_at' => now(),
                    // 'password'          => $oldUser->Password,
                    'password'          => Hash::make($oldUser->Password),
                    'hint'              => $oldUser->Password,
                    'image'             => null,
                    'is_active'         => 1,
                    'created_by'        => null,
                    'updated_by'        => null,
                    'branch_id'         => $oldUser->branch_id ?? null,
                    'business_id'       => null,
                    'remember_token'    => null,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }
        });

        $this->info('Legacy users migrated successfully.');
        return Command::SUCCESS;
    }
}
