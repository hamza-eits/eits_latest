<?php

namespace App\Http\Controllers\Accounting;


use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Startup\Party;
use App\Models\Accounting\Journal;
use Illuminate\Support\Facades\DB;
use App\Models\Accounting\ChartOfAccount;
use App\Http\Controllers\Controller; //import base controller

class BalanceSheetController extends Controller
{  
    /*
        public function show(Request $request)
        {
            
            $date = $request->date ?? today('Y-m-d');


            $level_one = ChartOfAccount::where('level', 1)
            ->whereIn('type', ['asset', 'liability', 'equity'])
            ->get();

            foreach ($level_one as $account) {
                $level_two = ChartOfAccount::where('parent_id', $account->id)->get();

                $topData = [
                    'first' => $account->name,
                    'second' => []
                ];

                foreach ($level_two as $account) {
                    $level_three = ChartOfAccount::where('parent_id', $account->id)->get();

                    $secondData = [
                        'second' => $account->name,
                        'third' => []
                    ];
                    
                    $sum_of_level_3 = 0;
                    foreach ($level_three as $account) {
                        $level_four = ChartOfAccount::where('parent_id', $account->id)->get();

                        $thirdData = [
                            'third' => $account->name,
                            'fourth' => [] // Initialize fourth level
                        ];

                        $sum_of_level_4 = 0;

                        
                        foreach ($level_four as $account) {


                            $totalDebit = Journal::where('chart_of_account_id', $account->id)->where('date','<=',$date)->sum('debit');
                            $totalCredit = Journal::where('chart_of_account_id', $account->id)->where('date','<=',$date)->sum('credit');
                            $balance = $totalDebit - $totalCredit;

                            if($balance != 0){
                                $thirdData['fourth'][] = [
                                    'name' => $account->name,
                                    'total_debit' => $totalDebit,
                                    'total_credit' => $totalCredit,
                                    'balance' => $totalDebit - $totalCredit
                                ];
                            }
                            
                            
                            
                            $sum_of_level_4 += $balance;       
                        }
                        
                        if($sum_of_level_4 != 0){
                            $secondData['third'][] = $thirdData;
                        }
                        $sum_of_level_3 += $sum_of_level_4;

                    }
                    if($sum_of_level_3 != 0){
                        $topData['second'][] = $secondData;
                    }
                }

                $data[] = $topData;
            }




            $leftLoop = $data[0];

            $rightLoop =array_slice($data, 1);
            
            $expense_coa = ChartOfAccount::where('level', 4)
            ->where('type', 'expense')
            ->get()
            ->pluck('id');

            $exp_totalDebit = Journal::whereIn('chart_of_account_id', $expense_coa)->where('date','<=',$date)->sum('debit');
            $exp_totalCredit = Journal::whereIn('chart_of_account_id', $expense_coa)->where('date','<=',$date)->sum('credit');
            $exp_blance = $exp_totalDebit - $exp_totalCredit;



            $revenue_coa = ChartOfAccount::where('level', 4)
            ->where('type', 'revenue')
            ->get()
            ->pluck('id');

            $rev_totalDebit = Journal::whereIn('chart_of_account_id', $revenue_coa)->where('date','<=',$date)->sum('debit');
            $rev_totalCredit = Journal::whereIn('chart_of_account_id', $revenue_coa)->where('date','<=',$date)->sum('credit');
            $rev_blance = $rev_totalCredit - $rev_totalDebit;

            $profit = $rev_blance - $exp_blance;
            
            // dd($profit);

            // return response()->json([$leftLoop]);

            return view('accounting.balance_sheet.show', compact('leftLoop', 'rightLoop','profit'));

            // $pdf = PDF::loadView('accounting.balance_sheet.pdf', compact('leftLoop', 'rightLoop','profit'));  
            // $pdf->setPaper('A4', 'landscape');
            // return $pdf->stream();
        }

    */


    // public function show(Request $request)
    // {
        
    //     $date = $request->date ?? today()->format('Y-m-d');

    //     $assetData = $this->buildAccountData('asset', $date);
    //     $liabilityData = $this->buildAccountData('liability', $date);
    //     $equityData = $this->buildAccountData('equity', $date);



    //     return view('accounting.balance_sheet.show', compact('assetData', 'liabilityData','equityData'));
    // }

    // /**
    //  * Build data for a given account type (expense or revenue)
    //  *
    //  * @param string $type
    //  * @param string $date
    //  * @return array
    //  */
    // private function buildAccountData(string $type, string $date): array
    // {
    //     $accounts = ChartOfAccount::where('level', 3)
    //         ->where('type', $type)
    //         ->get();

    //     $data = [];

    //     foreach ($accounts as $account) {
    //         $level3Name = $account->name;
    //         $level4Accounts = ChartOfAccount::where('parent_id', $account->id)->get();

    //         $level4 = [];
    //         $level3Balance = 0;

    //         foreach ($level4Accounts as $childAccount) {
    //             [$debit, $credit] = $this->getAccountSums($childAccount->id, $date);
    //             $balance = $type === 'asset'
    //                 ? $debit - $credit
    //                 : $credit - $debit;

    //             $level3Balance += $balance;

    //             if ($balance != 0) {
    //                 $level4[] = [
    //                     'name'   => $childAccount->name,
    //                     'debit'  => $debit,
    //                     'credit' =>$credit,
    //                 ];
    //             }
    //         }

    //         if ($level3Balance != 0) {
    //             $data[] = [
    //                 'level3Name'    => $level3Name,
    //                 'level3Balance' => $level3Balance,
    //                 'level4'        => $level4
    //             ];
    //         }
    //     }

    //     return $data;
    // }

    // /**
    //  * Get total debit and credit for a given account up to a date
    //  *
    //  * @param int $accountId
    //  * @param string $date
    //  * @return array [debit, credit]
    //  */
    // private function getAccountSums(int $accountId, string $date): array
    // {
    //     $debit = Journal::where('chart_of_account_id', $accountId)
    //         ->where('date', '<=', $date)
    //         ->sum('debit');

    //     $credit = Journal::where('chart_of_account_id', $accountId)
    //         ->where('date', '<=', $date)
    //         ->sum('credit');

    //     return [$debit, $credit];
    // }

    // public function request()
    // {
    //     return view('accounting.balance_sheet.request');
    // }
  

    public function show(Request $request)
    {
        $fromDate = $request->fromDate ?? date('Y-m-01');
        $toDate   = $request->toDate   ?? date('Y-m-t');
        $comparedType = $request->comparedType ?? 'period';
        $comparedCount = $request->comparedCount ?? 1;
        $dateRangeSelector = $request->dateRangeSelector ?? 'This Month';

        // Generate comparison dates
        if ($comparedType === 'year') {
            $dates = $this->comparedYearDates($fromDate, $toDate, $comparedCount,$dateRangeSelector);
        } else {
            $dates = $this->comparedMonthDates($fromDate, $toDate, $comparedCount);
        }


        $asset = $this->generateReport($dates,'A');
        $liability = $this->generateReport($dates,'L');
        $equity = $this->generateReport($dates,'C');
        $suspense = $this->generateReport($dates,'S');

        return view('comparison_reports.balance_sheet.show', compact(
            'fromDate',
            'toDate',
            'comparedType',
            'comparedCount',
            'asset',
            'liability',
            'equity',
            'suspense',
            'dates',
            'dateRangeSelector'
        ));

    }

    
    public function generateReport($dates,$code)
    {
        // Level 2  Accounts
        $level2Accounts = $this->getLevel2Account($code);

        $finalData = [];


        foreach($level2Accounts as $level2)
        {
            // Reset Level 2 container
            $level2Data = [
                'level2Name' => $level2->ChartOfAccountName,
                'level3' => []
            ];

            $level2Balance = 0;

            // Level 3 Accounts
            $level3Accounts = $this->getLevel2ChildAccounts($level2->ChartOfAccountID,$code);


            foreach ($level3Accounts as $level3) {
                
                $level3Data = [];

                 foreach ($dates as $date) {

                    $journal = $this->getAccountDebitAndCredit($level3->ChartOfAccountID,$date['fromDate'],$date['toDate']);

                    $level3Data[] = [
                        'label' => $date['label'],
                        'dr' => $journal->dr ?? 0,
                        'cr' => $journal->cr ?? 0,
                    ];
                }

                //check balance if whole date range is zero then dont add that  
                $level3Balance = $this->getBalanceAmount($level3Data);

                $level2Balance += $level3Balance;

                if($level3Balance != 0)
                {
                    $level2Data['level3'][] = [
                        'name' => $level3->ChartOfAccountName,
                        'data' => $level3Data
                    ];
                }
                
            }

            if($level2Balance != 0)
            {
                $finalData[] = $level2Data;
            }

        }

        return $finalData;


    }

    public function getLevel2Balance(array $level2Data)
    {
        return response()->json(collect($level2Data));
        
    }

    public function getBalanceAmount(array $level3Data)
    {
        return collect($level3Data)->sum(function ($item) {
            return $item['cr'] - $item['dr'];
        });
    }

    public function getLevel2Account($code)
    {
        return  DB::table('chart_of_accounts')
            ->where('type', $code)
            ->where('Level', 2)
            ->get();
    }

    public function getLevel2ChildAccounts($parent_coa_id, $code)
    {
        return DB::table('chart_of_accounts')
            ->where('type', $code)
            ->where('Level', 3)
            ->where('L2', $parent_coa_id)
            ->get();

    }

    public function getAccountDebitAndCredit($coa_id,$startDate,$endDate)
    {
        return DB::table('journals')
            ->where('chart_of_account_id ', $coa_id)
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw('SUM(debit) as dr, SUM(credit) as cr')
            ->first();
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

    public function comparedYearDates($fromDate, $toDate, $comparedCount,$dateRangeSelector)
    {
        $dates = [];

        for ($i = 0; $i < $comparedCount; $i++) {

            $from = Carbon::parse($fromDate)->subYearsNoOverflow($i);
            $to   = Carbon::parse($toDate)->subYearsNoOverflow($i);

            $dates[] = [
                // 'label'    => $from->format('Y'), // Year label
                'label'    => $this->getDateRangeLabel($from, $to,$dateRangeSelector), // Year label
                'fromDate' => $from->format('Y-m-d'),
                'toDate'   => $to->format('Y-m-d'),
            ];
        }

        return $dates;
    }


    public function getDateRangeLabel($from,$to,$dateRangeSelector)
    {
        return match ($dateRangeSelector){

            "Today" => $from->format('d M Y'),
            "Yesterday" => $from->format('d M Y'),

            "This Year" => $from->format('Y'),
            "Previous Year" => $from->format('Y'),
           
            default => $from->format('M Y')
        };
    }

}
