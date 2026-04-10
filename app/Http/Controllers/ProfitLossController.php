<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Accounting\ChartOfAccount;
use App\Models\Accounting\Journal;

class ProfitLossController extends Controller
{
    public function show(Request $request)
    {
        // $journals = Journal::all();
        // return response()->json($journals);
        $fromDate = $request->fromDate ?? date('Y-m-01');
        $toDate   = $request->toDate   ?? date('Y-m-t');

        $comparedType = $request->comparedType ?? 'period';
        $comparedCount = $request->comparedCount ?? 1;
        $dateRangeSelector = $request->dateRangeSelector ?? 'This Month';

        // Generate comparison dates
        if ($comparedType === 'year') {
            $dates = $this->comparedYearDates($fromDate, $toDate, $comparedCount, $dateRangeSelector);
        } else {
            $dates = $this->comparedMonthDates($fromDate, $toDate, $comparedCount);
        }


        $revenue = $this->generateReport($dates, 'revenue');
        $expense = $this->generateReport($dates, 'expense');

        return view('comparison_reports.profit_loss.show', compact(
            'fromDate',
            'toDate',
            'comparedType',
            'comparedCount',
            'revenue',
            'expense',
            'dates',
            'dateRangeSelector'
        ));
    }


    public function generateReport($dates, $type)
    {
        // Get Level 2 Accounts
        $level2Accounts = $this->getLevel2Account($type);

        $finalData = [];

        foreach ($level2Accounts as $level2) {
            // Reset Level 2 container
            $level2Data = [
                'level2Name' => $level2->name,
                'level3' => []
            ];

            $level2Balance = 0;

            // Get child accounts (Level 3 or deeper)
            $level3Accounts = $this->getLevel2ChildAccounts($level2->id, $type);

            foreach ($level3Accounts as $level3) {

                $level3Data = [];

                foreach ($dates as $date) {

                    [$dr, $cr] = $this->getAccountDebitAndCredit($level3->id, $date['fromDate'], $date['toDate']);

                    $level3Data[] = [
                        'label' => $date['label'],
                        'dr' => $dr,
                        'cr' => $cr,
                    ];
                }

                // Calculate balance based on account type
                $level3Balance = $this->getBalanceAmount($level3Data, $type);

                $level2Balance += $level3Balance;

                if ($level3Balance != 0) {
                    $level2Data['level3'][] = [
                        'name' => $level3->name,
                        'data' => $level3Data
                    ];
                }
            }

            if ($level2Balance != 0) {
                $finalData[] = $level2Data;
            }
        }
        return $finalData;
    }

    public function getLevel2Balance(array $level2Data)
    {
        return response()->json(collect($level2Data));
    }

    public function getBalanceAmount(array $level3Data, $type)
    {
        // For revenue: cr - dr (credit is positive)
        // For expense: dr - cr (debit is positive)
        return collect($level3Data)->sum(function ($item) use ($type) {
            if ($type === 'revenue') {
                return $item['cr'] - $item['dr'];
            } elseif ($type === 'expense') {
                return $item['dr'] - $item['cr'];
            }
            return 0;
        });
    }

    public function getLevel2Account($type)
    {
        // Get all Level 1 (Revenue/Expense) accounts first
        $level1 = ChartOfAccount::where('type', $type)
            ->where('level', 1)
            ->first();

        if (!$level1) {
            return collect();
        }

        // Get Level 2 accounts that are children of Level 1
        return ChartOfAccount::where('parent_id', $level1->id)
            ->where('level', 2)
            ->get();
    }

    public function getLevel2ChildAccounts($parent_coa_id, $type)
    {
        // Get all descendant accounts recursively (Level 3, 4, etc.)
        return $this->getAccountDescendants($parent_coa_id);
    }

    public function getAccountDescendants($parentId)
    {
        // Recursively get all descendants of an account
        $children = ChartOfAccount::where('parent_id', $parentId)->get();
        $descendants = collect();

        foreach ($children as $child) {
            $descendants->push($child);
            // Recursively get children of this child
            $descendants = $descendants->concat($this->getAccountDescendants($child->id));
        }

        return $descendants;
    }

    public function getAccountDebitAndCredit($coa_id, $startDate, $endDate)
    {
        // Sum debit and credit for the account within the date range
        $debit = Journal::where('chart_of_account_id', $coa_id)
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('debit');

        $credit = Journal::where('chart_of_account_id', $coa_id)
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('credit');

        return [$debit, $credit];
    }


    public function comparedMonthDates($fromDate, $toDate, $comparedCount)
    {
        $dates = [];

        for ($i = 0; $i < $comparedCount; $i++) {

            $from = Carbon::parse($fromDate)->subMonthsNoOverflow($i);
            $to   = Carbon::parse($toDate)->subMonthsNoOverflow($i);

            $dates[] = [
                'label'    => $from->format('M Y'), // Month Name + Year
                'fromDate' => $from->format('Y-m-d'),
                'toDate'   => $to->format('Y-m-d'),
            ];
        }

        return $dates;
    }

    public function comparedYearDates($fromDate, $toDate, $comparedCount, $dateRangeSelector)
    {
        $dates = [];

        for ($i = 0; $i < $comparedCount; $i++) {

            $from = Carbon::parse($fromDate)->subYearsNoOverflow($i);
            $to   = Carbon::parse($toDate)->subYearsNoOverflow($i);

            $dates[] = [
                // 'label'    => $from->format('Y'), // Year label
                'label'    => $this->getDateRangeLabel($from, $to, $dateRangeSelector), // Year label
                'fromDate' => $from->format('Y-m-d'),
                'toDate'   => $to->format('Y-m-d'),
            ];
        }

        return $dates;
    }


    public function getDateRangeLabel($from, $to, $dateRangeSelector)
    {
        return match ($dateRangeSelector) {

            "Today" => $from->format('d M Y'),
            "Yesterday" => $from->format('d M Y'),

            "This Year" => $from->format('Y'),
            "Previous Year" => $from->format('Y'),

            default => $from->format('M Y')
        };
    }
}
