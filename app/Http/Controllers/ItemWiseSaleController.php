<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Inventory\Item;
use App\Models\Inventory\InvoiceDetail;

class ItemWiseSaleController extends Controller
{
    public function show(Request $request)
    {
        $request->validate([]);

        $fromDate = $request->fromDate ?? date('Y-m-01');
        $toDate   = $request->toDate   ?? date('Y-m-t');
        $comparedType = $request->comparedType ?? 'period';

        $comparedCount = $request->comparedCount ?? 1;
        $dateRangeSelector = $request->dateRangeSelector ?? 'This Month';

        //Generate comparison dates
        if ($comparedType === 'year') {
            $dates = $this->comparedYearDates($fromDate, $toDate, $comparedCount, $dateRangeSelector);
        } else {
            $dates = $this->comparedMonthDates($fromDate, $toDate, $comparedCount);
        }

        $items = Item::all();
        $finalData = [];

        foreach ($items as $item) {
            $itemWiseSales = [
                'name' => $item->name,
                'sales' => []
            ];

            foreach ($dates as $date) {
                // Use Eloquent models to get invoice details for this item
                $itemRecords = InvoiceDetail::whereBetween('date', [$date['fromDate'], $date['toDate']])
                    ->where('item_id', $item->id)
                    ->get();

                $itemWiseSales['sales'][] = [
                    'no_of_sales' => $itemRecords->count(),
                    'total_invoice_amount' => $itemRecords->sum('total'),
                    'profit' =>  $itemRecords->sum('margin_amount'),
                ];
            }

            $finalData[] = $itemWiseSales;
        }

        $totals = [];

        foreach ($dates as $i => $date) {
            $totals[$i] = [
                'no_of_sales' => 0,
                'total_invoice_amount' => 0,
                'profit' => 0,
            ];

            foreach ($finalData as $row) {
                $totals[$i]['no_of_sales'] += $row['sales'][$i]['no_of_sales'];
                $totals[$i]['total_invoice_amount'] += $row['sales'][$i]['total_invoice_amount'];
                $totals[$i]['profit'] += $row['sales'][$i]['profit'];
            }
        }

        return view('comparison_reports.item_wise_sales.show', compact(
            'fromDate',
            'toDate',
            'comparedType',
            'comparedCount',
            'dates',
            'finalData',
            'dateRangeSelector',
            'totals',
        ));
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
