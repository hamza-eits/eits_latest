<?php

namespace App\Models\Inventory;

use App\Models\Inventory\Item;
use App\Models\Startup\ServiceType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoiceDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'invoice_master_id',
        'type',
        'invoice_no',
        'service_type_id',
        'item_id',
        'quantity',
        'engg_description',
        'is_lump_sum',
        'purchase_unit_price',
        'cost_unit_price',
        'selling_unit_price',
        'unit_margin_percentage',
        'unit_margin_amount',
        'cost_amount',
        'margin_amount',
        'gross_amount',
        'net_amount',
        'tax_type',
        'tax_rate',
        'tax_amount',
        'total',
    ];

   
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function formattedQuantityValue(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->is_lump_sum == 1 ? 'LS' : $this->quantity
        );
    }

    public static function getItemMaxStockPurchaseFIFO($item_id)
    {
        //get both purchase and sale from InvoiceDetail table
        $details = InvoiceDetail::where('item_id', $item_id)
                ->whereIn('type',['PI','SI','PIR'])
                ->orderBy('date','asc')
                ->orderBy('id','asc')
                ->get();

        //calcualte total qty sold till date        
        $totalSellQty = $details->where('type','SI')->sum('quantity');
        $totalReturnQty = $details->where('type','PIR')->sum('quantity');
        $totalSoldQty = $totalSellQty + $totalReturnQty;

        //get all purchase
        $purchases = $details->where('type','PI');

        $id = 0;

        // Loop through each purchase and subtract the sold quantity from the totalSoldQty
        foreach($purchases as $purchase) {
            $id = $purchase->id;  // Store the current purchase ID
            $totalSoldQty -= $purchase->quantity;  // Decrease the totalSoldQty by the current purchase quantity

            // Optional: Output the current purchase ID and updated totalSoldQty for debugging
            // echo 'id: '.$id.' Qty: '.$totalSoldQty.'<br>';

            // Stop the loop when totalSoldQty becomes zero or negative, indicating that the required quantity has been sold
            if ($totalSoldQty < 1) {
                break;  // Exit the loop if no more quantity is left to subtract
            }
        }

        /**
         * If the total sold quantity becomes  exactly zero 
         * it means the last purchase in the loop was fully sold
         * */ 
        // In that case, increment the purchase ID to exclude it from further processing
        if ($totalSoldQty == 0) {
            $id++;  // Skip the current purchase as it's fully sold
        }


        $maxPurchase = InvoiceDetail::where('item_id', $item_id)
        ->where('type','PI')
        ->where('id','>=',$id)
        ->max('cost_unit_price');
        
        
        $data = [
            'id'=> $id,
            'totalSoldQty'=> $totalSoldQty,
            'maxPurchase' => $maxPurchase != null ? $maxPurchase : 0
        ];
        return $data;

       
    } 

    

    

    public static function stockQty($item_id)
    {
        $purcahse = InvoiceDetail::where('item_id', $item_id)->where('type','PI')->sum('quantity');
        $sell = InvoiceDetail::where('item_id', $item_id)->where('type','SI')->sum('quantity');
        $return = InvoiceDetail::where('item_id', $item_id)->where('type','PIR')->sum('quantity');

        $bal = $purcahse - ($sell + $return);

        return $bal;
    }
}
