<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Crm\FollowUp;
use App\Models\Startup\User;
use App\Models\Startup\ServiceType;

class CalendarController extends Controller
{
    public function index()
    {
        $agents = User::role('agent')->orderBy('name')->get();

        $agentColors = [];
        $colors = $this->getAgentColorsList();
        foreach ($agents as $agent) {
            // Use agent ID for stable color assignment
            $agentColors[$agent->id] = $colors[$agent->id % count($colors)];
        }

        $pagetitle = "Calendar";

        return view('crm.calendar.index', compact('agents', 'agentColors', 'pagetitle'));
    }

    private function getAgentColorsList()
    {
        return ['#FF5733', '#33FF57', '#3357FF', '#FF33A1', '#795548', '#33FFF5', '#F5FF33', '#FF8C33', '#8C33FF', '#33FF8C'];
    }

    public function ajax_followup(Request $request)
    {
        $start = $request->start;
        $end = $request->end;
        $agentId = $request->agent_id;

        $query = FollowUp::with('lead.agent');

        $user = auth()->user();
        if ($user && !$user->hasRole('admin')) {
            $query->whereHas('lead', function ($q) use ($user) {
                $q->where('agent_id', $user->id);
            });
        }

        if ($start && $end) {
            $query->whereBetween('date', [$start, $end]);
        }

        if ($agentId) {
            $query->whereHas('lead', function ($q) use ($agentId) {
                $q->where('agent_id', $agentId);
            });
        }

        $followUps = $query->get();

        $events = [];

        $colors = $this->getAgentColorsList();

        foreach ($followUps as $followUp) {
            $lead = $followUp->lead;
            if (!$lead) continue;

            $agentId = $lead->agent_id;
            // Stable color assignment based on Agent ID
            $color = $colors[$agentId % count($colors)];

            $serviceName = '-';
            if ($lead->service_id) {
                $service = ServiceType::find($lead->service_id);
                if ($service) $serviceName = $service->name;
            }

            $events[] = [
                'id' => 'followup_' . $followUp->id,
                'title' => $lead->full_name . ': ' . $followUp->remarks,
                'start' => $followUp->date . ' ' . ($followUp->time ?? '00:00:00'),
                'color' => $color,
                'textColor' => '#ffffff',
                'remarks' => $followUp->remarks,
                'notes' => $followUp->notes ?? '',
                'customer_name' => $lead->full_name,
                'phone' => $lead->phone_number,
                'branch' => $lead->city ?? '-',
                'service' => $serviceName,
                'agent_name' => $lead->agent ? $lead->agent->name : '-',
                'lead_id' => $lead->id,
                'lead_url' => route('lead.index', ['open_lead' => $lead->id]),
            ];
        }

        return response()->json($events);
    }

    public function update(Request $request, $id)
    {
        $followUp = FollowUp::find($id);
        if (!$followUp) {
            return response()->json(['message' => 'Follow-up not found'], 404);
        }

        $updateData = [
            'date' => $request->date,
            'remarks' => $request->remarks,
            'notes' => $request->notes,
        ];

        $followUp->update($updateData);

        return response()->json(['message' => 'Follow-up updated successfully']);
    }
}
