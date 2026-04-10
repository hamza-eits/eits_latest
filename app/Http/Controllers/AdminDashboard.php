<?php

namespace App\Http\Controllers;

use App\Models\Accounting\ChartOfAccount;
use App\Models\Startup\User;
use Illuminate\Http\Request;

use App\Models\Inventory\Item;
use App\Models\Accounting\Journal;
use Illuminate\Support\Facades\DB;

class AdminDashboard extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {

        $today = date('Y-m-d');


        $total_users = User::count();

       

        $todayReceipts = [
            'cash' => DB::table('journals')
                                ->where('chart_of_account_id',config('coa.cash_in_hand'))
                                ->where('date', $today)
                                ->where('type', 'CR')
                                ->sum('debit'),

            'bank1' => DB::table('journals')
                                ->where('chart_of_account_id',config('coa.adcbBank'))
                                ->where('date', $today)
                                ->where('type', 'BR')
                                ->sum('debit'),    

            'bank2' => 0, 

            'total' =>  DB::table('journals')
                            ->where('date', $today)
                            ->whereIn('type', ['CR', 'BR'])
                            ->sum('debit'),
        ];

        $customerBalance = DB::table('journals')
            ->where('chart_of_account_id', config('coa.ar_customers'))
            ->select( DB::raw('COALESCE(SUM(debit),0) -  COALESCE(SUM(credit),0) as balance'))
            ->value('balance');

        $supplerOutstanding = DB::table('journals')
            ->where('chart_of_account_id', config('coa.ap_suppliers'))
            ->select( DB::raw('COALESCE(SUM(credit),0) - COALESCE(SUM(debit),0)  as outstanding'))
            ->value('outstanding');

           

        $todayIncome = DB::table('journals')
            ->where('chart_of_account_id', config('coa.service_revenue_it_sevices'))
            ->sum('credit');
        
        // $todayIncome

        $data =  [
            'customerBalance' => $customerBalance,
            'supplerOutstanding' => $supplerOutstanding,
            'todayIncome' => $todayIncome,
            'yearlyPnl' => $this->yearlyProfitAndLoss(2025),
        ];   



       

        $cashAndBankSummary = [
            [
                'name' => 'Cash in Hand',
                'balance' => DB::table('journals')
                    ->where('chart_of_account_id', config('coa.cash_in_hand'))
                    ->select(DB::raw('COALESCE(SUM(debit),0) - COALESCE(SUM(credit),0) as balance'))
                    ->value('balance'),
            ],
            [
                'name' => 'ADCB Bank',
                'balance' => DB::table('journals')
                    ->where('chart_of_account_id', config('coa.adcbBank'))
                    ->select(DB::raw('COALESCE(SUM(debit),0) - COALESCE(SUM(credit),0) as balance'))
                    ->value('balance'),
            ],
            // [
            //     'name' => 'RAK Bank',
            //     'balance' => 0,
            // ]

        ];
        
        $itemWiseSale = $this->itemWiseSale();

        
        
        
        return view('admin_dashboard.index', 
            compact(
                'total_users','todayReceipts','data','cashAndBankSummary','itemWiseSale'
        ));
    }


    public function itemWiseSale()
    {
        
        $currentMonth = date('m');
        
       

        $totalSale = DB::table('invoice_details')
            ->where('type','SI')
            ->whereMonth('date',$currentMonth)
            ->sum('total');


        $itemWiseSale = [];
        $items = Item::with(['invoiceDetails' => function ($query) use ($currentMonth){
                $query->select('id','date','item_id','type','total');
                $query->whereMonth('date',$currentMonth);
                $query->where('type','SI');
            }])
            ->where('is_active',1)
            ->select('id','name','is_active')
            ->get();
        
        foreach($items as $item)
        {
            $sale = $item->invoiceDetails->sum('total');
            if($sale > 0)
            {
                $itemWiseSale[] = [
                    'name' => $item->name,
                    'amount' => $sale/$totalSale * 100,
                ];
            }
        }

        return $itemWiseSale;
    }

    public function yearlyProfitAndLoss($year)
    {
        $expense_coa = ChartOfAccount::where('level', 4)
        ->where('type', 'expense')
        ->get()
        ->pluck('id');

        $exp_totalDebit = Journal::whereIn('chart_of_account_id', $expense_coa)->whereYear('date',$year)->sum('debit');
        $exp_totalCredit = Journal::whereIn('chart_of_account_id', $expense_coa)->whereYear('date',$year)->sum('credit');
        $exp_blance = $exp_totalDebit - $exp_totalCredit;



        $revenue_coa = ChartOfAccount::where('level', 4)
        ->where('type', 'revenue')
        ->get()
        ->pluck('id');

        $rev_totalDebit = Journal::whereIn('chart_of_account_id', $revenue_coa)->whereYear('date',$year)->sum('debit');
        $rev_totalCredit = Journal::whereIn('chart_of_account_id', $revenue_coa)->whereYear('date',$year)->sum('credit');
        $rev_blance = $rev_totalCredit - $rev_totalDebit;

        $profit = $rev_blance - $exp_blance;

        return $profit; 


    }
    

    
}
