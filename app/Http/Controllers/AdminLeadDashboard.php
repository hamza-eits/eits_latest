<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Crm\Lead;
use App\Models\Crm\FollowUp;
use Illuminate\Http\Request;
use App\Models\Crm\LeadActivity;
use App\Services\AdminLeadDashboardService;
use Illuminate\Foundation\Auth\User;

class AdminLeadDashboard extends Controller
{
    protected $adminLeadDashboardService;
    public function __construct(AdminLeadDashboardService $adminLeadDashboardService)
    {
        $this->adminLeadDashboardService = $adminLeadDashboardService;
    }
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::today()->subDay()->toDateString(); // e.g., "2025-04-09"

       
        $tenDaysAgo = Carbon::today()->subDays(10)->toDateString();
    
        $dates = [];

        for ($i = 7; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            if (!$date->isSunday()) {
                $dates[] = ['date' => $date->toDateString()];
            }
        }

        $users = User::all();

        $leadCreatedCount    = $this->adminLeadDashboardService->leadCreatedCountLineChart($dates, $users);
        // $followupsCount       = $this->followupsLineChart($dates, $users);
        $leadActivitiesCount = $this->adminLeadDashboardService->leadActivitiesCountlineChart($dates, $users);
        $followupsCount       = $this->adminLeadDashboardService->followupsDonutChart($dates, $users);
        $leadStatuses       = $this->adminLeadDashboardService->agentLeadStatuses($users);


        // return response()->json($leadCreatedCount);
        


        return view('admin_lead_dashboard',compact('dates','leadCreatedCount','followupsCount','leadActivitiesCount','leadStatuses','users'));
    }

    
    
    

   
}
