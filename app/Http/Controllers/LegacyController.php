<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LegacyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        DB::transaction(function () {

            DB::connection('legacy')
            ->table('leads')
            ->orderBy('id')
            ->chunk(500, function ($oldLeads) {

                    $insertData = [];

                    foreach ($oldLeads as $oldLead) {
                        $insertData[] = [
                            'id' => $oldLead->id,
                            'date'                  => $oldLead->created_at ?? null,
                            'customer_id'           => $oldLead->partyid && DB::table('parties')->where('id', $oldLead->partyid)->where('id', $oldLead->partyid)->exists() ? $oldLead->partyid : null,
                            'full_name'             => $oldLead->name ?? null,
                            'email'                 => $oldLead->email ?? null,
                            'position'              => $oldLead->position ?? null,
                            'company_name'          => $oldLead->company_name ?? null,
                            'website'               => $oldLead->website ?? null,
                            'phone_number'          => $oldLead->tel ?? null,
                            'other_phone_number'    => $oldLead->other_tel ?? null,
                            'lead_value'            => $oldLead->amount ?? null,
                            'city'                  => $oldLead->city ?? null,
                            'state'                 => $oldLead->state ?? null,
                            'country'               => $oldLead->country ?? null,
                            'address'               => $oldLead->address ?? null,
                            'zip_code'              => $oldLead->zip_code ?? null,
                            'language'              => $oldLead->language ?? null,
                            'description'           => trim(($oldLead->business_details ?? '') . "\n" . ($oldLead->remarks ?? '')),

                            'custom1'               => $oldLead->service ?? null,
                            'custom2'               => $oldLead->channel ?? null,
                            'custom3'               => $oldLead->sub_service_id ?? null,
                            'custom4'               => $oldLead->currency ?? null,

                            'type'                  => $oldLead->status ?? null,
                            'agent_id'              => $oldLead->agent_id && DB::table('users')->where('id', $oldLead->agent_id)->exists() ? $oldLead->agent_id : null,
                            'source_id'             => isset($oldLead->source_id) && DB::table('sources')->where('id', $oldLead->source_id)->exists() ? $oldLead->source_id : null,
                            'status_id'             => isset($oldLead->status_id) && DB::table('lead_statuses')->where('id', $oldLead->status_id)->exists() ? $oldLead->status_id : null,
                            'priority_id'           => isset($oldLead->priority_id) && DB::table('priorities')->where('id', $oldLead->priority_id)->exists() ? $oldLead->priority_id : null,
                            'qualified_status_id'   => isset($oldLead->approved_status) && DB::table('qualified_statuses')->where('id', $oldLead->approved_status)->exists() ? $oldLead->approved_status : null,
                            'service_id'            => $oldLead->service_id && DB::table('service_types')->where('id', $oldLead->service_id)->exists() ? $oldLead->service_id : null,
                            'campaign_id'           => $oldLead->campaign_id && DB::table('campaigns')->where('id', $oldLead->campaign_id)->exists() ? $oldLead->campaign_id : null,
                            'ad_id'                 => isset($oldLead->ad_id) && DB::table('ads')->where('id', $oldLead->ad_id)->exists() ? $oldLead->ad_id : null,
                            'form_id'               => isset($oldLead->form_id) && DB::table('forms')->where('id', $oldLead->form_id)->exists() ? $oldLead->form_id : null,
                            'leadgen_id'            => isset($oldLead->leadgen_id) && DB::table('leadgens')->where('id', $oldLead->leadgen_id)->exists() ? $oldLead->leadgen_id : null,
                            'page_id'               => isset($oldLead->page_id) && DB::table('pages')->where('id', $oldLead->page_id)->exists() ? $oldLead->page_id : null,
                            'adgroup_id'            => isset($oldLead->adgroup_id) && DB::table('adgroups')->where('id', $oldLead->adgroup_id)->exists() ? $oldLead->adgroup_id : null,
                            'created_by'            => isset($oldLead->created_by) && DB::table('users')->where('id', $oldLead->created_by)->exists() ? $oldLead->created_by : null,
                            'updated_by'            => isset($oldLead->updated_by) && DB::table('users')->where('id', $oldLead->updated_by)->exists() ? $oldLead->updated_by : null,

                            'created_time'          => $oldLead->created_time ?? null,
                            'is_active'             => $oldLead->is_active ?? 1,

                            'created_at'            => $oldLead->created_at ?? now(),
                            'updated_at'            => $oldLead->updated_at ?? now(),
                        ];
                    }

                   foreach (array_chunk($insertData, 100) as $chunk) {
                        DB::table('leads')->insert($chunk);
                    }
                     return response()->json($insertData);
                });
       
        // return response()->json(['message' => 'Legacy data migrated successfully.']);
});

    }
}
