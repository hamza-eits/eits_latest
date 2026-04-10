<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MetaWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $challenge = $request->input('hub_challenge');
        $verify_token = $request->input('hub_verify_token');

        if ($verify_token == "03005852885") {
            
            Log::info("Token Matched");
            
            //sending back hub_challenge field data to facebook it is required in response in order to verify
            return response($challenge, 200);
        }
        

        // Decoding JSON content from the request
        $data = json_decode($request->getContent(), true);
          Log::info($data);
                  $leadgen_id = $data['entry'][0]['changes'][0]['value']['leadgen_id'];

           Log::info($leadgen_id);
            //for test we are returning here
            //   return response('Webhook received', 200);
          

        $leadgen_id = $data['entry'][0]['changes'][0]['value']['leadgen_id'];

        // $accessToken = 'EAAPZA8uG2nZBkBOyZBqqqpAax97PiK5h2WEXH1woJ80jE4vOPQLSegXiJcAsCp1rkn7T87Wc2c1ESmiWcfZAsdmeIQ5CZA1iDKV4Y0A6wZAVLhQrFRG9ZAWMN92OzjA9OuJ3HtSiWjGMbV8AuJMBLGhaOmrvlHl430nZBXcopnAcVWQLpSR1w5ybNwZDZD';
        
        $accessToken = 'EAAIZAmPbVZCXcBO61qWn1EZBPlCdpMdNojypWf1ur39ER08T6t9vZAU4ekNDOFzyu2ZA3Vx4D9IZBW8uZAkELdTU2a1Dv7M1NdOzzHINRObF1JckaCPjPAniJBeTOZAQjjfAiN10ZCZAN1Xi2raB3sycQa8x9mTkwuhFZAcI6gYQ78mslqs2FVe0CpAWMoMrC3RnFiN';
        
        $response = Http::get("https://graph.facebook.com/v22.0/$leadgen_id", [
            'access_token' => $accessToken,
            'limit' => 50
        ]);



        
        $fieldData =  $response['field_data'];

        $fullName = null;
        $email = null;
        $phone_number = null;
        foreach ($fieldData as $item) {
            if (strpos($item['name'], 'full_name') !== false) {
                $fullName = $item['values'][0] ?? null;
            }
           
            if (strpos($item['name'], 'email') !== false) {
                $email = $item['values'][0] ?? null;
            }
            if (strpos($item['name'], 'phone_number') !== false) {
                $phone_number = $item['values'][0] ?? null;
            }
        }
        
        $agent = DB::table('v_agent_leads_count')->orderBy('lead_count','asc')->first();
        $agent_id = $agent->id;        
        
        $lead = DB::table('leads')->insert([
            'name' => $fieldData[0]['values'][0],
            'tel' => $fieldData[1]['values'][0],
            'other_tel' => $fieldData[2]['values'][0],
            'status' => 'Pending',
            'agent_id' => $agent_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
       
        return response('Webhook received', 200);
    }
    
   

   

    public function test(Request $request)
    {
        Log::info('Meta Webhook Request:', $request->all());
        $challenge = $request->input('hub_challenge');
        $verify_token = $request->input('hub_verify_token');

        if ($verify_token == "03005852885") {
            Log::info("Token Matched");

            return response($challenge, 200);
        }
        
        return response()->json(['status' => 'success']);
    }

    public function manuallyStoreLead($leadgen_id)
    {
       
        $accessToken = 'EAAIZAmPbVZCXcBO61qWn1EZBPlCdpMdNojypWf1ur39ER08T6t9vZAU4ekNDOFzyu2ZA3Vx4D9IZBW8uZAkELdTU2a1Dv7M1NdOzzHINRObF1JckaCPjPAniJBeTOZAQjjfAiN10ZCZAN1Xi2raB3sycQa8x9mTkwuhFZAcI6gYQ78mslqs2FVe0CpAWMoMrC3RnFiN';
        
        $response = Http::get("https://graph.facebook.com/v22.0/$leadgen_id", [
            'access_token' => $accessToken,
            'limit' => 50
        ]);
        
        $fieldData =  $response['field_data'];
        Log::info($fieldData);


        $fullName = null;
        $email = null;
        $phone_number = null;
        foreach ($fieldData as $item) {
            if (strpos($item['name'], 'full_name') !== false) {
                $fullName = $item['values'][0] ?? null;
            }
           
            if (strpos($item['name'], 'email') !== false) {
                $email = $item['values'][0] ?? null;
            }
            if (strpos($item['name'], 'phone_number') !== false) {
                $phone_number = $item['values'][0] ?? null;
            }
        }
        
        $agent = DB::table('v_agent_leads_count')->orderBy('lead_count','asc')->first();
        $agent_id = $agent->id;        
        
        $lead = DB::table('leads')->insert([
            'name' => $fullName,
            'tel' => $email,
            'other_tel' =>  $phone_number,
            'status' => 'Pending',
            'agent_id' => $agent_id,
            'field_data' => json_encode($fieldData),
            'channel' => 'Facebook',
            'created_at' => now(),
            'updated_at' => now()
        ]);
       
        return response('Webhook received', 200);
    }
    // public function manuallyStoreLead($leadgen_id = null)
    // {
       
    //     $fieldData = [
    //         [
    //             "name" => "which_international_travel_destination_are_you_planning?",
    //             "values" => ["Europe"]
    //         ],
    //         [
    //             "name" => "phone_number",
    //             "values" => ["+123456789"]
    //         ],
    //         [
    //             "name" => "do_you_want_a_visit_visa_or_study_visa_in_any_country_in_the_world?_",
    //             "values" => ["Study Visa"]
    //         ],
    //         [
    //             "name" => "full_name",
    //             "values" => ["John Doe"]
    //         ],
    //         [
    //             "name" => "how_many_members_you_want_to_apply_for?_",
    //             "values" => ["3"]
    //         ],
    //         [
    //             "name" => "email",
    //             "values" => ["johndoe@example.com"]
    //         ]
    //     ];
    //     dd($fieldData);
    //     $fullName = null;
    //     $email = null;
    //     $phone_number = null;
    //     foreach ($fieldData as $item) {
    //         if (strpos($item['name'], 'full_name') !== false) {
    //             $fullName = $item['values'][0] ?? null;
    //         }
           
    //         if (strpos($item['name'], 'email') !== false) {
    //             $email = $item['values'][0] ?? null;
    //         }
    //         if (strpos($item['name'], 'phone_number') !== false) {
    //             $phone_number = $item['values'][0] ?? null;
    //         }
    //     }
        
    //     dd($fullName,$email,$phone_number);
        
    //     // $agent = DB::table('v_agent_leads_count')->orderBy('lead_count','asc')->first();
    //     // $agent_id = $agent->id;        
    //     $agent_id = 1;        
        
    //     $lead = DB::table('leads')->insert([
    //         'name' => $fieldData[0]['values'][0],
    //         'tel' => $fieldData[1]['values'][0],
    //         'other_tel' => $fieldData[2]['values'][0],
    //         'status' => 'Pending',
    //         'agent_id' => $agent_id,
    //         'created_at' => now(),
    //         'updated_at' => now()
    //     ]);
       
    //     return response('Webhook received', 200);
    // }
    public function manuallyStoreLead11($leadgen_id = null)
    {
        $lead = DB::table('leads')->where('id',7)->first();

        $data = json_decode($lead->field_data);
        foreach($data as $value)
        {
            echo str_replace("_", " ", $value->name);
            echo str_replace("_", " ", $value->values[0]);
            echo $value->values[0];

        }




        dd('done');



        $fieldData = [
            [
                "name" => "which_international_travel_destination_are_you_planning?",
                "values" => ["Europe"]
            ],
            [
                "name" => "phone_number",
                "values" => ["+123456789"]
            ],
            [
                "name" => "do_you_want_a_visit_visa_or_study_visa_in_any_country_in_the_world?_",
                "values" => ["Study Visa"]
            ],
            [
                "name" => "full_name",
                "values" => ["John Doe"]
            ],
            [
                "name" => "how_many_members_you_want_to_apply_for?_",
                "values" => ["3"]
            ],
            [
                "name" => "email",
                "values" => ["johndoe@example.com"]
            ]
        ];
      
        $fullName = null;
        $email = null;
        $phone_number = null;
        foreach ($fieldData as $item) {
            if (strpos($item['name'], 'full_name') !== false) {
                $fullName = $item['values'][0] ?? null;
            }
           
            if (strpos($item['name'], 'email') !== false) {
                $email = $item['values'][0] ?? null;
            }
            if (strpos($item['name'], 'phone_number') !== false) {
                $phone_number = $item['values'][0] ?? null;
            }
        }
        
        // dd($fullName,$email,$phone_number);
        
        // $agent = DB::table('v_agent_leads_count')->orderBy('lead_count','asc')->first();
        // $agent_id = $agent->id;        
        $agent_id = 1;        
        
        $lead = DB::table('leads')->insert([
            'date' => date('Y-m-d'),
            'full_name' => $fullName,
            'email' => $email,
            'phone_number' =>  $phone_number,
            'source_id' => 1,
            'status_id' => 1,
            'agent_id' => $agent_id,
            'field_data' => json_encode($fieldData),
            'created_By' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
       
        return response('Webhook received', 200);
    }


}