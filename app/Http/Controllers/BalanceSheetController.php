<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Accounting\ChartOfAccount;
use App\Models\Accounting\Journal;

class BalanceSheetController extends Controller
{
    public function show(Request $request)
    {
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

        $asset = $this->generateReport($dates, 'asset');
        $liability = $this->generateReport($dates, 'liability');
        $equity = $this->generateReport($dates, 'equity');

        return view('comparison_reports.balance_sheet.show', compact(
            'fromDate',
            'toDate',
            'comparedType',
            'comparedCount',
            'asset',
            'liability',
            'equity',
            'dates',
            'dateRangeSelector'
        ));
    }

    public function generateReport($dates, $type)
    {
        $level3Accounts = ChartOfAccount::where('type', $type)
            ->where('level', 3)
            ->get();

        $finalData = [];

        foreach ($level3Accounts as $level3) {
            $level3Data = [];
            $level3Balance = 0;

            // Get level 4 child accounts
            $level4Accounts = ChartOfAccount::where('parent_id', $level3->id)->get();

            foreach ($level4Accounts as $level4) {
                $level4Data = [];

                foreach ($dates as $date) {
                    [$dr, $cr] = $this->getAccountSums(
                        $level4->id,
                        $date['fromDate'],
                        $date['toDate']
                    );

                    $level4Data[] = [
                        'label' => $date['label'],
                        'dr' => $dr,
                        'cr' => $cr,
                    ];
                }

                // Calculate balance for this level 4 account
                $balance = collect($level4Data)->sum(function ($item) use ($type) {
                    return $type === 'asset' ? $item['dr'] - $item['cr'] : $item['cr'] - $item['dr'];
                });

                $level3Balance += $balance;

                if ($balance != 0) {
                    $level3Data[] = [
                        'name' => $level4->name,
                        'data' => $level4Data
                    ];
                }
            }

            if ($level3Balance != 0) {
                $finalData[] = [
                    'level3Name' => $level3->name,
                    'level4' => $level3Data
                ];
            }
        }

        return $finalData;
    }

    private function getAccountSums(int $accountId, string $fromDate, string $toDate): array
    {
        $debit = Journal::where('chart_of_account_id', $accountId)
            ->whereBetween('date', [$fromDate, $toDate])
            ->sum('debit');

        $credit = Journal::where('chart_of_account_id', $accountId)
            ->whereBetween('date', [$fromDate, $toDate])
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
