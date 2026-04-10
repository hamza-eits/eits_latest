<?php

namespace App\Services;

use App\Models\Crm\Job;
use App\Models\Startup\Tax;
use Illuminate\Http\Request;
use App\Models\Startup\Party;
use App\Models\Inventory\Item;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory\InvoiceDetail;
use App\Models\Inventory\InvoiceMaster;
use Illuminate\Support\Facades\Validator;

class BoqService
{

    /**
     * Validates the incoming request.
     *
     * @throws \Exception If validation fails.
     */
    public function validateRequest(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'date' => 'required',
            'customer_id' => 'required',
            'agent_id' => 'required',
            'item_id.*' => 'required',
            'quantity.*' => 'required',
            'service_type_id.*' => 'required',
        ]);


        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }
    }


    public function createOrUpdateBoqInvoiceMaster(Request $request, $id = null)
    {
        $data = [
            'date' => $request->date,
            'due_date' => $request->due_date,
            'reference_no' => $request->reference_no,
            'customer_id' => $request->customer_id,
            'total_quantity' => $request->total_quantity,
            'total_gross_amount' => null,
            'total_net_amount' => $request->item_total_amount,
            'item_total_amount' => $request->item_total_amount,

            'total_project_cost' => $request->total_project_cost,

            'total_margin_percentage' => $request->total_margin_percentage,
            'total_margin_amount' => $request->total_margin_amount,

            'total_margin_after_vender_vat' => $request->total_margin_after_vender_vat,
            'total_margin_percentage_after_vender_vat' => $request->total_margin_percentage_after_vender_vat,

            'discount_type' => 'fixed',
            'discount_value' => $request->total_discount_amount, //as type is fixed
            'total_discount_amount' => $request->total_discount_amount,

            'total_after_discount' => $request->total_after_discount,

            'tax_type' => 'exclusive',
            'tax_value' => null, //as type is fixed
            'total_tax_amount' => $request->total_tax_amount,

            'grand_total' => $request->grand_total,
            'total_material_cost' => $request->total_material_cost,
            'labour_cost' => $request->labour_cost,
            'transport_cost' => $request->transport_cost,
            'material_delivery_cost' => $request->material_delivery_cost,

            'location' => $request->location,
            'state' => $request->state,
            'country' => $request->country,


            'customer_terms' => $request->customer_terms,
            'status' => $request->status,
            'created_by' => Auth::user()->id,
            'agent_id' => $request->agent_id ?? Auth::user()->id,
        ];

        if ($id) {

            $invoiceMaster = InvoiceMaster::find($id);
            $invoiceMaster->update($data);
        } else {
            $type = 'BOQ';
            $invoice_no = InvoiceMaster::generateInvoiceNo($type);
            $data['type'] = $type;
            $data['invoice_no'] = $invoice_no;
            $data['reference_no'] = InvoiceMaster::nextBoqReferenceNo();

            $invoiceMaster = InvoiceMaster::create($data);
        }

        return $invoiceMaster;
    }

    public function createBoqInvoiceDetails(Request $request, $invoiceMaster)
    {
        for ($i = 0; $i < count($request->item_id); $i++) {
            $invoiceDetail = InvoiceDetail::create([
                'invoice_master_id' => $invoiceMaster->id,
                'date'              => $invoiceMaster->date,
                'type'              => $invoiceMaster->type,
                'invoice_no'        => $invoiceMaster->invoice_no,

                'item_id'           => $request->item_id[$i],
                'service_type_id'   => $request->service_type_id[$i],
                'engg_description'   => $request->engg_description[$i],
                'is_lump_sum'       => $request->is_lump_sum[$i],
                'quantity'          => $request->quantity[$i],
                'cost_unit_price'   => $request->cost_unit_price[$i],
                'selling_unit_price'=> $request->selling_unit_price[$i],
                'unit_margin_percentage'=> $request->unit_margin_percentage[$i],
                'unit_margin_amount'=> $request->unit_margin_amount[$i],
                'margin_amount'     => $request->margin_amount[$i],
                'cost_amount'       => $request->cost_amount[$i],
                // 'gross_amount'      => $request->total[$i],
                'net_amount'        => $request->net_amount[$i],
                'tax_type'          => $request->tax_type[$i],
                'tax_rate'          => $request->tax_rate[$i],
                'tax_amount'        => $request->tax_amount[$i],
                'total'             => $request->total[$i],
            ]);
        }
    }


    /**
     * @param boq_id
     * @param sale_invoice_id
     */
    public function syncBoqAndSaleInvoice($boq_id, $sale_invoice_id)
    {
        $boq = InvoiceMaster::find($boq_id);
        $saleInvoice = InvoiceMaster::find($sale_invoice_id);

        if ($boq && $saleInvoice) {
            $boq->update(['reference_sale_invoice_id' => $saleInvoice->id]);
            $saleInvoice->update(['reference_boq_id' => $boq->id]);
        } else {
            throw new \Exception("Connecting Error");
        }
    }


    /**
     * Generates a structured array of invoice details based on the provided Invoice Master object.
     *
     * This method ensures that each item includes the latest FIFO cost amount. A fresh array is
     * constructed because the cost at the time of BOQ creation may differ from the current cost.
     *
     * @param InvoiceMaster $invoiceMasterBoq Invoice master with relationship 'details' 
     * @return array  A structured array of invoice details with updated FIFO cost values.
     */

    public function prepareSaleInvoiceDetail($invoiceMasterBoq)
    {
        foreach ($invoiceMasterBoq->details as $detail) {
            $itemStockQtyCheck = $detail->item->check_stock_qty ?? 0;
            $currentStockQty = InvoiceDetail::stockQty($detail->item_id);
            $orderQty = $detail->quantity;
            
            $itemData = $this->generateItemMargin($detail->item_id,$detail->quantity,$detail->selling_unit_price);
            $costUnitPrice = $itemData['cost_unit_price'];

            /**
             * Determine if the item is out of stock:
             * If 'check-stock-qty' flag is enabled (equals '1') 
             * and the current stock quantity is less than the ordered quantity,
             * then set $isOutOfStock to 1 (true), otherwise 0 (false).
             */
            $isOutOfStock = $itemStockQtyCheck == '1' &&  $currentStockQty <  $orderQty ? 1 : 0;


            $data[] = [
                'item_id' => $detail->item_id,
                'itemName' => $detail->item->name,
                'serviceTypeName' => $detail->serviceType->name ?? 'N/A',
                'serviceTypeId' => $detail->service_type_id,

                'itemStockQtyCheck' => $itemStockQtyCheck,
                'isOutOfStock' => $isOutOfStock,

                'currentStockQty' => ($itemStockQtyCheck == 1) ? $currentStockQty : '-',
                'formattedQuantityValue' => $detail->formattedQuantityValue,
                'quantity' => $detail->quantity,
                'isLumpSum' => $detail->is_lump_sum,

                'cost_unit_price' => $costUnitPrice,
                'selling_unit_price' => $detail->selling_unit_price,

                'cost_amount' => $orderQty * $costUnitPrice,

                'net_amount' => $detail->net_amount,

                'tax_type' => $detail->tax_type,
                'tax_rate' => $detail->tax_rate,
                'tax_amount' => $detail->tax_amount,

                'total' => $detail->total,
            ];
        }

        return $data;
    }

    public  function generateItemMargin($item_id,$inputQty,$sellingPrice)
    {
        $loopStopId = InvoiceDetail::getItemMaxStockPurchaseFIFO($item_id);
        
        //using FIFO method get id of that purchase that is not sold yet
        $id = $loopStopId['id'];
        
        //using FIFO method get quantity that is unsold in that purchase 
        $purchaseQty = $loopStopId['totalSoldQty'] * -1;
      
        $requiredQty = $inputQty;
        
        
        $totalPurchaseCost = 0;

        //check if purchase(where loop stoped) is fully sold or partially sold 
        if($purchaseQty > 0)
        {
            $purchase = InvoiceDetail::find($id);
            $purchaseUnitCost = $purchase->cost_unit_price;

            
            if($requiredQty > $purchaseQty)
            {
                $totalPurchaseCost += $purchaseQty *  $purchaseUnitCost;
            }else{
                $totalPurchaseCost += $requiredQty *  $purchaseUnitCost;
            }

            $requiredQty -= $purchaseQty;
        }

        $availablePurchaseStock = InvoiceDetail::where('type','PI')
        ->where('item_id', $item_id)
        ->where('id','>',$loopStopId)
        ->get();

        foreach($availablePurchaseStock as $purchase)
        {
            // echo "Required Quantity:".$requiredQty;
            
           
            if($requiredQty > 0)
            {
                $purchaseQty = $purchase->quantity;
                $purchaseUnitCost = $purchase->cost_unit_price;


                if($requiredQty > $purchaseQty)
                {
                    $totalPurchaseCost += $purchaseQty *  $purchaseUnitCost;
                }else{
                    $totalPurchaseCost += $requiredQty *  $purchaseUnitCost;
                }

                $requiredQty -= $purchase->quantity;
                
                //it means required quantity exceed from stock 
                if($requiredQty <= 0)
                {
                    break;
                }  
            }    
        }

        $costUnitPrice = $totalPurchaseCost/$inputQty;
        $unitMargin = $sellingPrice - $costUnitPrice;

       
        $data = [
            'cost_unit_price'    => $costUnitPrice,
            'cost_amount'        => $costUnitPrice * $inputQty,
            'unit_margin_amount' => $unitMargin,
            'margin_amount'      => $unitMargin * $inputQty,
        ];
        
        return $data;
    }
    /**
     * @param InvoiceMaster $invoiceMasterBoq Invoice master with relationship 'details'
     * @return array A structured array with updated (material_cost,project_cost, margin_amount)
     */

    public function prepareSaleInvoiceSummary($invoiceMasterBoq, $newMaterialCostAmount)
    {
        $materialCost = $newMaterialCostAmount;
        $labourCost = $invoiceMasterBoq->labour_cost;
        $transportCost = $invoiceMasterBoq->transport_cost;
        $deliveryCost = $invoiceMasterBoq->material_delivery_cost;

        $projectCost = $materialCost + $labourCost + $transportCost + $deliveryCost;

        $totalAfterDiscount = $invoiceMasterBoq->total_after_discount;
        $marginAmount = $totalAfterDiscount - $projectCost;
        $marginPercentage = ($marginAmount / $totalAfterDiscount) * 100;
        $marginPercentage = round($marginPercentage, 2);

        $materialVat = $materialCost * 0.05;
        $marginAmountVenderVat = $marginAmount - $materialVat;
        $marginPercentageVenderVat = ($marginAmountVenderVat / $totalAfterDiscount) * 100;
        $marginPercentageVenderVat = round($marginPercentageVenderVat, 2);


        $summaryData = [

            'total_material_cost' =>  $materialCost,
            'labour_cost' =>  $labourCost,
            'transport_cost' => $transportCost,
            'material_delivery_cost' => $deliveryCost,
            'total_project_cost' => $projectCost,

            'total_margin_amount' => $marginAmount,
            'total_margin_percentage' => $marginPercentage,

            'total_margin_after_vender_vat' => $marginAmountVenderVat,
            'total_margin_percentage_after_vender_vat' => $marginPercentageVenderVat,

            'item_total_amount' => $invoiceMasterBoq->item_total_amount,
            'total_discount_amount' => $invoiceMasterBoq->total_discount_amount,
            'total_after_discount' => $invoiceMasterBoq->total_after_discount,
            'total_tax_amount' => $invoiceMasterBoq->total_tax_amount,
            'grand_total' => $invoiceMasterBoq->grand_total,


        ];

        return $summaryData;
    }


    public function createSaleInvoiceMasterFromBoq(Request $request, $boq)
    {
       
        $saleInvoice = $boq->replicate();
        $invoice_no = InvoiceMaster::generateInvoiceNo('SI');

        $saleInvoice->invoice_no = $invoice_no;
        $saleInvoice->type = 'SI';

        $saleInvoice->total_material_cost = $request->total_material_cost;
        $saleInvoice->total_project_cost = $request->total_project_cost;

        $saleInvoice->total_margin_amount = $request->total_margin_amount;
        $saleInvoice->total_margin_percentage = $request->total_margin_percentage;

        $saleInvoice->total_margin_after_vender_vat = $request->total_margin_after_vender_vat;
        $saleInvoice->total_margin_percentage_after_vender_vat = $request->total_margin_percentage_after_vender_vat;

        $saleInvoice->save();

        return $saleInvoice;
    }

    public function createSaleInvoiceDetails(Request $request, $saleInvoice)
    {
        for ($i = 0; $i < count($request->item_id); $i++) 
        {

            $qty = $request->quantity[$i];
            $unitSelling = $request->selling_unit_price[$i];
            $unitCost = $request->cost_unit_price[$i];
            $unitMargin = $unitSelling - $unitCost;

            InvoiceDetail::create([
                'invoice_master_id' => $saleInvoice->id,
                'date'              => $saleInvoice->date,
                'type'              => $saleInvoice->type,
                'invoice_no'        => $saleInvoice->invoice_no,

                'item_id'           => $request->item_id[$i],
                'service_type_id'   => $request->service_type_id[$i],
                'quantity'          => $request->quantity[$i],
                'is_lump_sum'          => $request->is_lump_sum[$i],

                'cost_unit_price'   => $unitCost,
                'selling_unit_price' => $unitSelling,

                'unit_margin_amount' => $unitMargin,
                'margin_amount'     => $unitMargin * $qty,

                'cost_amount'      => $unitCost * $qty,

                'net_amount'        => $request->net_amount[$i],
                'tax_type'          => $request->tax_type[$i],
                'tax_rate'          => $request->tax_rate[$i],
                'tax_amount'        => $request->tax_amount[$i],
                'total'             => $request->total[$i],
            ]);
        }
    }

    


   
}
