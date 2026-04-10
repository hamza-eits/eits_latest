<?php

namespace App\Http\Controllers\Crm;

use App\Models\Crm\Lead;
use App\Models\Startup\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Crm\FollowUp;
use App\Models\Crm\LeadActivity;

class LeadReportController extends Controller
{
    public function request()
    {

        return view('crm.lead_report.request');
    }

    public function show(Request $request)
    {
        $startDate = $request->startDate;
        $endDate = $request->endDate;

        // $agents = User::where('type','agent')->get();
        $users = User::all();
        $data = [];
        foreach($users as $user)
        {
            $data [] = [
                'name' => $user->name,
                'leads_created' => Lead::where('created_by', $user->id)
                                    ->whereDate('created_at', '>=', $startDate)
                                    ->whereDate('created_at', '<=', $endDate)
                                    ->count(),


                'follow_ups_created' => FollowUp::where('created_by', $user->id)
                                            ->whereDate('created_at', '>=', $startDate)
                                            ->whereDate('created_at', '<=', $endDate)
                                            ->count(),

                'lead_activities_created' => LeadActivity::where('created_by', $user->id)
                                                ->whereDate('created_at', '>=', $startDate)
                                                ->whereDate('created_at', '<=', $endDate)
                                                ->count(),
            ];
        }
        
       return view('crm.lead_report.show', compact('data'));
    }
}
