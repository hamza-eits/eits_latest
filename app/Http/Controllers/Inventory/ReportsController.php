<?php

namespace App\Http\Controllers\Inventory;

use Illuminate\Http\Request;
use App\Models\Inventory\Item;
use App\Http\Controllers\Controller;
use App\Models\Inventory\InvoiceDetail;

class ReportsController extends Controller
{
    public function itemInventoryRequest()
    {
        $items = Item::all();
        return view('inventory.reports.item_inventory.request', compact('items'));
    }

    public function itemInventoryShow(Request $request)
    {
        $endDate = $request->date;

        $items = Item::select('id','name')->get();
        $data = [];
        foreach($items as $item)
        {
            $invoiceDetail = InvoiceDetail::where('item_id',$item->id)
            ->where('date','<=',$endDate)    
            ->whereIn('type',['PI','SI'])
            ->get();

            $stockIn = $invoiceDetail->where('type','PI')->sum('quantity');
            $stockOut = $invoiceDetail->where('type','SI')->sum('quantity');
            $balance = $stockIn - $stockOut;

            $data[] = [
                'name' => $item->name,
                'category' => $item->category->name ?? 'N/A',
                'stockIn' => $stockIn,
                'stockOut' =>  $stockOut,
                'balance' => $balance
            ];
        }


        return view('inventory.reports.item_inventory.show', compact('data'));
    }
}
