<?php

namespace App\Services;

use App\Models\Crm\Lead;
use App\Models\Crm\Status;
use App\Models\Crm\FollowUp;
use App\Models\Crm\LeadActivity;


class AdminLeadDashboardService
{
    public function leadCreatedCountLineChart($dates, $users)
    {

        $data = [];
        foreach($users as $user)
        {

            $userData = [];

            foreach($dates as $date){
                $count = Lead::where('created_by', $user->id)
                ->whereDate('created_at', $date)
                ->count();

                $userData[] = $count;

            }

            $data [] = [
                'name' => $user->name,
                'data' => $userData
            ];
        }

        return $data;
    }

    public function followupsLineChart($dates, $users)
    {

        $data = [];
        foreach($users as $user)
        {

            $userData = [];

            foreach($dates as $date){
                $count = FollowUp::where('created_by', $user->id)
                ->whereDate('created_at', $date)
                ->count();

                $userData[] = $count;

            }

            $data [] = [
                'name' => $user->name,
                'data' => $userData
            ];
        }

        return $data;
    }
    public function followupsDonutChart($dates, $users)
    {

        $totalCount = FollowUp::whereDate('created_at','>=' ,$dates[0])
        ->whereDate('created_at','<=', end($dates))
        ->count();

        $data = [
            'total' => $totalCount,
            [
                'userData' => []
            ]
        ];

        foreach ($users as $user)
        {

            $userCount = FollowUp::where('created_by', $user->id)
            ->whereDate('created_at','>=' ,$dates[0])
            ->whereDate('created_at','<=', end($dates))
            ->count();

            $data['userData'][] = [
                'name' => $user->name,
                'y' =>  $totalCount > 0 ?  $userCount/$totalCount : 0, // Get total count
            ];
        }

        return $data;
    }

    public function leadActivitiesCountlineChart($dates, $users)
    {

        $data = [];
        foreach($users as $user)
        {

            $userData = [];

            foreach($dates as $date){
                $count = LeadActivity::where('created_by', $user->id)
                ->whereDate('created_at', $date)
                ->count();

                $userData[] = $count;

            }

            $data [] = [
                'name' => $user->name,
                'data' => $userData
            ];
        }

        return $data;
    }


    public function agentLeadStatuses($users)
    {

        $statuses = Status::whereIn('id',[1,3,7])->get();


        foreach ($statuses as $status)
        {
            $userData = [];
            foreach($users as $user)
            {
                $count = Lead::where('agent_id', $user->id)
                    ->where('status_id', $status->id)
                    ->count();

                $userData[] = $count;    
            }


            $data[] = [
                'name' => $status->name,
                'data' => $userData
            ];
        }

        return $data;
        
    }

}