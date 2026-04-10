<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateLegacyLeads extends Command
{
    protected $signature = 'legacy:migrate-leads';
    protected $description = 'Migrate legacy leads directly without jobs';

    public function handle()
    {
        $this->info('Starting legacy leads migration...');

        // Truncate destination table
        DB::table('leads')->truncate();
        $this->info('Leads table truncated.');

        DB::connection('legacy')
            ->table('leads')
            ->orderBy('id')
            ->chunk(500, function ($oldLeads) {

                $insertData = [];

                foreach ($oldLeads as $oldLead) {
                    $insertData[] = [
                        'id' => $oldLead->id,
                        'date' => $oldLead->created_at,
                        'customer_id' => $oldLead->partyid,
                        'full_name' => $oldLead->name,
                        'email' => null,
                        'position' => null,
                        'company_name' => $oldLead->name,
                        'website' => null,
                        'phone_number' => $oldLead->tel,
                        'other_phone_number' => $oldLead->other_tel,
                        'lead_value' => $oldLead->amount,
                        'city' => null,
                        'state' => null,
                        'country' => null,
                        'address' => null,
                        'zip_code' => null,
                        'language' => null,
                        'description' => $oldLead->remarks,
                        'custom1' => null,
                        'custom2' => null,
                        'custom3' => null,
                        'custom4' => null,
                        'type' => null,
                        'agent_id' => $oldLead->agent_id,
                        'source_id' => $this->mapSource($oldLead->channel),
                        'status_id' => $this->mapStatus($oldLead->status),
                        'priority_id' => null,
                        'qualified_status_id' => $this->mapQualifiedStatus($oldLead->approved_status),
                        'service_id' => $oldLead->service_id,
                        'campaign_id' => $oldLead->campaign_id,
                        'ad_id' => null,
                        'form_id' => null,
                        'leadgen_id' => null,
                        'created_time' => null,
                        'page_id' => null,
                        'adgroup_id' => null,
                        'created_by' => $oldLead->branch_id,
                        'updated_by' => $oldLead->branch_id,
                        'is_active' => 1,
                        'created_at' => $oldLead->created_at,
                        'updated_at' => $oldLead->updated_at,
                    ];
                }

                DB::table('leads')->insert($insertData);

                $this->info('Inserted ' . count($insertData) . ' leads...');
            });

        $this->info('Legacy leads migration completed successfully.');

        return Command::SUCCESS;
    }

    /* ---------------- MAPPERS ---------------- */

    private function mapSource($channel): ?int
    {
        return [
            'facebook'  => 1,
            'instagram' => 2,
            'twitter'   => 3,
            'linkedin'  => 4,
            'google'    => 5,
            'referral'  => 6,
        ][strtolower($channel)] ?? null;
    }

    private function mapStatus($status): int
    {
        return [
            'pending'       => 1,
            'assigned'      => 2,
            'qualified'     => 3,
            'survey done'   => 4,
            'in progress'   => 5,
            'rejected'      => 8,
            'disqualified'  => 8,
            'no response'   => 1,
        ][strtolower($status)] ?? 1;
    }

    private function mapQualifiedStatus($approvedStatus): int
    {
        return [
            2  => 1,
            3  => 2,
            4  => 1,
            5  => 4,
            6  => 4,
            7  => 4,
            8  => 4,
            9  => 2,
            10 => 3,
            11 => 1,
            12 => 1,
            13 => 4,
        ][$approvedStatus] ?? 1;
    }
}
