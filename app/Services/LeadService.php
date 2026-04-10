<?php

namespace App\Services;

use App\Models\Crm\Lead;
use App\Models\Startup\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadService
{
    /**
     * @param Request $request
     * @param string $userType 
     * @param int $userId
     */

    function getFilteredLeads(Request $request, string $userType, int $userId)
    {
        return Lead::with(['agent', 'status', 'source', 'priority'])
            ->when($request->filled('filter_creation_date'), function ($q) use ($request) {
                $value = $request->filter_creation_date;

                if ($value === 'Today') {
                    $q->whereDate('created_at', today());
                } elseif ($value === 'Yesterday') {
                    $q->whereDate('created_at', today()->subDay());
                } elseif ($value === '3') {
                    $q->whereBetween('created_at', [today()->subDays(3), today()]);
                } elseif ($value === 'week') {
                    $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($value === 'month') {
                    $q->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
                } elseif ($value === 'last_month') {
                    $start = now()->subMonthNoOverflow()->startOfMonth();
                    $end = now()->subMonthNoOverflow()->endOfMonth();
                    $q->whereBetween('created_at', [$start, $end]);
                } elseif ($value === 'quarter') {
                    $month = now()->month;
                    $quarter = (int) ceil($month / 3);
                    $startMonth = ($quarter - 1) * 3 + 1;
                    $start = now()->setMonth($startMonth)->startOfMonth();
                    $end = (clone $start)->addMonths(2)->endOfMonth();
                    $q->whereBetween('created_at', [$start, $end]);
                } elseif ($value === 'year') {
                    $q->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()]);
                }
            })
            ->when($request->filled('filter_min_created_at'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->filter_min_created_at);
            })
            ->when($request->filled('filter_max_created_at'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->filter_max_created_at);
            })
            ->when($request->filled('filter_min_updated_at'), function ($q) use ($request) {
                $q->whereDate('updated_at', '>=', $request->filter_min_updated_at);
            })
            ->when($request->filled('filter_max_updated_at'), function ($q) use ($request) {
                $q->whereDate('updated_at', '<=', $request->filter_max_updated_at);
            })
            ->when($userType === 'agent', function ($q) use ($userId) {
                $q->where('agent_id', $userId);
            }, function ($q) use ($request) {
                if ($request->filled('filter_agent_id')) {
                    $q->where('agent_id', $request->filter_agent_id);
                }
            })
            ->when($request->filled('filter_source_id'), function ($q) use ($request) {
                $q->where('source_id', $request->filter_source_id);
            })
            ->when($request->filled('filter_status_id'), function ($q) use ($request) {
                $q->where('status_id', $request->filter_status_id);
            })
            ->when($request->filled('filter_priority_id'), function ($q) use ($request) {
                $q->where('priority_id', $request->filter_priority_id);
            })
            ->when($request->filled('filter_phone_number'), function ($q) use ($request) {
                $q->where('phone_number', 'like', '%' . $request->filter_phone_number . '%');
            })
            ->orderByDesc('date')
            ->orderByDesc('id');
    }

    public function getSourceCounts(Request $request, string $userType, int $userId): array
    {
        $baseQuery = $this->getFilteredLeads($request, $userType, $userId);

        $clone = function () use ($baseQuery) {
            return clone $baseQuery;
        };

        $whatsapp = $clone()->whereHas('source', function ($q) {
            $q->whereIn('name', ['Whatsaapp', 'WhatsApp']);
        })->count();

        $facebook = $clone()->whereHas('source', function ($q) {
            $q->where('name', 'Facebook');
        })->count();

        $instagram = $clone()->whereHas('source', function ($q) {
            $q->where('name', 'Instagram');
        })->count();

        $twitter = $clone()->whereHas('source', function ($q) {
            $q->where('name', 'Twitter');
        })->count();

        $linkedin = $clone()->whereHas('source', function ($q) {
            $q->where('name', 'Linkedin');
        })->count();

        $googleAds = $clone()->whereHas('source', function ($q) {
            $q->where('name', 'Goolge Ads');
        })->count();

        $referral = $clone()->whereHas('source', function ($q) {
            $q->where('name', 'Referral');
        })->count();

        $total = $clone()->count();

        return [
            'whatsapp' => $whatsapp,
            'facebook' => $facebook,
            'instagram' => $instagram,
            'twitter' => $twitter,
            'linkedin' => $linkedin,
            'google_ads' => $googleAds,
            'referral' => $referral,
            'total' => $total,
        ];
    }


    public function phoneNumberExistsInLeads(string $phoneNumber, $currentLeadId = null): bool
    {
        // Remove all non-digit characters
        $numericPhone = preg_replace('/\D/', '', $phoneNumber);

        // Get the last 9 digits
        $lastNineDigits = substr($numericPhone, -9);

        // Return false if fewer than 9 digits
        if (strlen($lastNineDigits) < 9) {
            return false;
        }

        $leadQuery = Lead::whereRaw('RIGHT(phone_number, 9) = ?', [$lastNineDigits]);

        // Exclude a specific Lead ID if provided
        if ($currentLeadId !== null) {
            $leadQuery->where('id', '!=', $currentLeadId);
        }

        return $leadQuery->exists();
    }

    public function validateRequest(Request $request, $isUpdate = false)
    {
        $rules = [
            'date' => 'required|date',
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'lead_value' => 'nullable|numeric|min:0',
            'agent_id' => 'nullable|exists:users,id',
            'source_id' => 'nullable|exists:lead_sources,id',
            'status_id' => 'nullable|exists:lead_statuses,id',
            'priority_id' => 'nullable|exists:lead_priorities,id',
            // Add other validation rules as needed
        ];

        if ($isUpdate) {
            // Additional rules for update if necessary
        }

        $request->validate($rules);
    }
}
