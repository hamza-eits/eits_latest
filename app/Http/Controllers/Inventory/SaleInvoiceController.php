<?php

namespace App\Http\Controllers\Inventory;

use App\Models\Startup\Tax;
use App\Models\Startup\User;
use Illuminate\Http\Request;
use App\Models\Startup\Party;
use App\Models\Inventory\Item;
use App\Models\Startup\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\Datatables\Datatables;
use App\Models\Crm\CustomerTerms;
use App\Models\Accounting\Journal;
use App\Models\Accounting\Voucher;
use Illuminate\Support\Facades\DB;
use App\Models\Startup\ServiceType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\InvoiceMasterService;
use App\Models\Inventory\InvoiceDetail;
use App\Models\Inventory\InvoiceMaster;
use Illuminate\Support\Facades\Validator;

class SaleInvoiceController extends Controller
{
    protected $invoiceMasterService;

    public function __construct(InvoiceMasterService $invoiceMasterService)
    {
        $this->invoiceMasterService =  $invoiceMasterService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $customers = Party::where('party_type', 'customer')->get();
        // $agents = User::where('type', 'agent')->get();
        $agents = User::getUserList();

        try {
            if ($request->ajax()) {


                $query = InvoiceMaster::ofType('SI')
                    ->with(['customer', 'agent'])
                    ->when(isset($request->payment_status), function ($query) use ($request) {
                        return $query->where('is_knocked_off', $request->payment_status);
                    })
                    ->when($request->start_date, function ($query, $startDate) {
                        return $query->where('date', '>=', $startDate);
                    })
                    ->when($request->end_date, function ($query, $endDate) {
                        return $query->where('date', '<=', $endDate);
                    })
                    ->when($request->filter_customer_id, fn($q) => $q->where('customer_id', $request->filter_customer_id))
                    ->when($request->filter_agent_id, fn($q) => $q->where('agent_id', $request->filter_agent_id))
                    ->orderByDesc('date')
                    ->orderByDesc('id');


                $data = $query->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column

                    ->addColumn('customer_name', function ($row) {
                        return $row->customer->business_name ?? 'N/A';
                    })
                    ->addColumn('agent', function ($row) {
                        return $row->agent->name ?? 'N/A';
                    })
                    ->addColumn('paid', function ($row) {
                        return Voucher::receivedAmount($row->id) ?? 0;
                    })
                    ->addColumn('balance_amount', function ($row) {
                        $receivedAmount =  Voucher::receivedAmount($row->id) ?? 0;
                        return $row->grand_total - $receivedAmount;
                    })

                    ->addColumn('status', function ($row) {

                        $statusClass = 'text-danger';
                        $status = 'Pending';

                        $receivedAmount =  Voucher::receivedAmount($row->id) ?? 0;
                        $balance = $row->grand_total - $receivedAmount;

                        if ($balance <= 0) {
                            $statusClass = 'text-success';
                            $status = 'Paid';
                        }

                        return '<span class="' . $statusClass . '">' . $status . '</span>';
                    })

                    ->addColumn('action', function ($row) {
                        return view('inventory.sale_invoices.partials.actions', compact('row'))->render();
                    })

                    ->rawColumns(['action', 'status']) // Mark these columns as raw HTML
                    ->make(true);
            }

            return view('inventory.sale_invoices.index', compact('customers', 'agents'));
        } catch (\Exception $e) {

            return back()->with('flash-danger', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        /**
         * Boq is converted to sale invoice after approval
         * sending boq data to sale invoice create
         * user will confirm the sale invoice(replicate of boq)
         */
        $id = $request->id; //boq id
        if ($id != null) {
            $invoiceMasterBoq = InvoiceMaster::with('details')->find($id);
        } else {
            $invoiceMasterBoq = new InvoiceMaster;
        }
        return view('inventory.sale_invoices.create', [
            'items' => Item::all(),
            'taxes' => Tax::all(),
            'customers' => Party::where('party_type', 'customer')->get(),
            'customerTerms' => CustomerTerms::where('is_active', 1)->get(),
            'invoiceMasterBoq' => $invoiceMasterBoq,
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $response = $this->validateStockQuantities($request);

        if ($response) {
            return $response;
        }


        // Start a transaction
        DB::beginTransaction();

        try {

            $invoiceMaster = $this->createOrUpdateInvoiceMaster($request, $request->invoice_master_id);


            $this->createInvoiceDetails($request, $invoiceMaster);


            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Invoice added successfully.',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack(); // Rollback the transaction if there's an error
            // Return a JSON response with an error message
            return response()->json([

                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    private function createOrUpdateInvoiceMaster(Request $request, $id = null)
    {
        $data = [

            'date' => $request->date,
            'type' => 'SI',
            'reference_no' => $request->reference_no,
            'description' => $request->description,
            'customer_id' => $request->customer_id,
            'total_quantity' => $request->total_quantity,

            'total_net_amount' => $request->total_net_amount,
            'total_tax_amount' => $request->total_tax_amount,
            'grand_total' => $request->grand_total,
        ];

        if ($id) {
            $invoiceMaster = InvoiceMaster::find($id);
            $invoiceMaster->update($data);

            $invoiceMaster->details()->delete(); //delete all data


        } else {
            $invoice_no = InvoiceMaster::generateInvoiceNo('SI');
            $data['invoice_no'] = $invoice_no;

            $invoiceMaster = InvoiceMaster::create($data);

            $sale_invoice_id = $invoiceMaster->id;
            $boq_id = $request->boq_id;

            $this->syncBoqAndSaleInvoice($boq_id, $sale_invoice_id);
        }

        return $invoiceMaster;
    }

    private function createInvoiceDetails(Request $request, $invoiceMaster)
    {
        $totalCostAmount = 0;
        $totalMarginAmount = 0;
        for ($i = 0; $i < count($request->item_id); $i++) {

            $data = $this->generateItemMargin($request->item_id[$i], $request->quantity[$i], $request->selling_unit_price[$i]);

            $invoiceDetail = InvoiceDetail::create([
                'invoice_master_id' => $invoiceMaster->id,
                'date'              => $invoiceMaster->date,
                'type'              => $invoiceMaster->type,
                'invoice_no'        => $invoiceMaster->invoice_no,

                'item_id'           => $request->item_id[$i],
                'quantity'          => $request->quantity[$i],
                'selling_unit_price' => $request->selling_unit_price[$i],

                'cost_unit_price'   => $data['cost_unit_price'],
                'cost_amount'       => $data['cost_amount'],
                'unit_margin_amount' => $data['unit_margin_amount'],
                'margin_amount'     => $data['margin_amount'],

                'net_amount'        => $request->net_amount[$i],
                'tax_type'          => $request->tax_type[$i],
                'tax_rate'          => $request->tax_rate[$i],
                'tax_amount'        => $request->tax_amount[$i],
                'total'             => $request->total[$i],
            ]);

            $totalCostAmount += $data['cost_amount'];
            $totalMarginAmount += $data['margin_amount'];
        }

        /**
         * Updating cost and margin amount in master because the figures they 
         * have are of boq and boq have the lastest max purchase and we need 
         */

        $invoiceMaster->update([
            'total_cost_amount' => $totalCostAmount,
            'total_margin_amount' => $totalMarginAmount,
        ]);
    }
    private function generateItemMargin($item_id, $inputQty, $sellingPrice)
    {
        $loopStopId = InvoiceDetail::getItemMaxStockPurchaseFIFO($item_id);

        //using FIFO method get id of that purchase that is not sold yet
        $id = $loopStopId['id'];

        //using FIFO method get quantity that is unsold in that purchase 
        $purchaseQty = $loopStopId['totalSoldQty'] * -1;

        $requiredQty = $inputQty;


        $totalPurchaseCost = 0;

        //check if purchase(where loop stoped) is fully sold or partially sold 
        if ($purchaseQty > 0) {
            $purchase = InvoiceDetail::find($id);
            $purchaseUnitCost = $purchase->cost_unit_price;


            if ($requiredQty > $purchaseQty) {
                $totalPurchaseCost += $purchaseQty *  $purchaseUnitCost;
            } else {
                $totalPurchaseCost += $requiredQty *  $purchaseUnitCost;
            }

            $requiredQty -= $purchaseQty;
        }

        $availablePurchaseStock = InvoiceDetail::where('type', 'PI')
            ->where('item_id', $item_id)
            ->where('id', '>', $loopStopId)
            ->get();

        foreach ($availablePurchaseStock as $purchase) {
            // echo "Required Quantity:".$requiredQty;


            if ($requiredQty > 0) {
                $purchaseQty = $purchase->quantity;
                $purchaseUnitCost = $purchase->cost_unit_price;


                if ($requiredQty > $purchaseQty) {
                    $totalPurchaseCost += $purchaseQty *  $purchaseUnitCost;
                } else {
                    $totalPurchaseCost += $requiredQty *  $purchaseUnitCost;
                }

                $requiredQty -= $purchase->quantity;

                //it means required quantity exceed from stock 
                if ($requiredQty <= 0) {
                    break;
                }
            }
        }

        $costUnitPrice = $totalPurchaseCost / $inputQty;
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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $data = InvoiceMaster::with('details')->find($id);
            $detailsGroupByService = $data->details->groupBy('service_type_id');
            $company = Company::first();

            $receivingVouchers = Voucher::where('invoice_master_id', $id)
                ->whereIn('code', ['BR', 'CR'])
                ->get();

            // return view('inventory.sale_invoices.pdf', compact('data','detailsGroupByService','company'));
            $pdf = Pdf::loadView('inventory.sale_invoices.pdf', compact('data', 'company', 'detailsGroupByService', 'receivingVouchers'));
            return $pdf->stream();
        } catch (\Exception $e) {
            // Return a JSON response with an error message
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $taxes = Tax::all();
            $customers = Party::where('party_type', 'customer')->get();
            $items = Item::all();
            $customerTerms = CustomerTerms::where('is_active', 1)->get();

            $invoiceMaster = InvoiceMaster::findOrFail($id);
            $newBoq = InvoiceMaster::findOrFail($invoiceMaster->invoice_master_type_boq_id);

            return view(
                'inventory.sale_invoices.edit',
                compact('invoiceMaster', 'newBoq', 'taxes', 'customers', 'items', 'customerTerms')
            );
        } catch (\Exception $e) {
            // Return a JSON response with an error message
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {


        DB::beginTransaction(); // Start a transaction

        try {
            $data = InvoiceMaster::find($id);
            $data->details()->delete();


            $data->delete(); // Delete the brand record

            DB::commit(); // Commit the transaction

            return response()->json([
                'success' => true,
                'message' => 'Sale Invoice Delete successfully.',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();  // Rollback the transaction if there is an error

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }




    public function posting($id)
    {

        DB::beginTransaction();
        try {
            $invoiceMaster = InvoiceMaster::with('details.item')->find($id);

            $narration = 'Sale Invoice - ' . $invoiceMaster->invoice_no;


            $arCustomer  = $invoiceMaster->grand_total;
            $outputTax  = $invoiceMaster->total_tax_amount;
            /**
             * Sale Invoice items
             * 1) Item-1 | qty:1 | cost@100:100 | sale@200:200 | outputTax@5% :10  | netTotal: 200 | grandTotal: 210 
             * 2) Item-2 | qty:1 | cost@200:200 | sale@400:400 | outputTax@5% :20  | netTotal: 400 | grandTotal: 420
             * 
             * arCustomer DR: 630
             * outputTax CR: 30
             * Journal Entry for Reveneue,Purchase,Cogs:
             * 
             *  - Loop through each invoice item to process the following:
             *    - Reveune CR(netTotal): 200 + 4000 = 600. - sale amount without any tax
             *    - Cogs DR(cost): 100 + 200 =300. - actual cost of item sold
             *    - Purchase Inventroy  CR(cost): 100 + 200 =300. - decrease the inventroy

             * 
             * Note: The tax received is payable to govt, and should be accounted for accordingly in the journal entries.
             */



            $commonData = [
                'date' => $invoiceMaster->date,
                'voucher_no' => $invoiceMaster->invoice_no,
                'type' => $invoiceMaster->type,
                'customer_id' => $invoiceMaster->customer_id,
                'invoice_master_id' => $invoiceMaster->id,
                'created_by' => Auth::user()->id,
                'created_at' => now()
            ];


            $accountsReceivableDebit = array_merge($commonData, [
                'chart_of_account_id' => config('coa.ar_customers'),
                'debit' => $arCustomer,
                'narration' => $narration,
            ]);
            Journal::create($accountsReceivableDebit);

            if ($outputTax > 0) {

                $outputTaxCredit = array_merge($commonData, [
                    'chart_of_account_id' => config('coa.ap_output_tax'),
                    'narration' => 'Tax amount',
                    'credit' => $outputTax,
                ]);
                Journal::create($outputTaxCredit);
            }


            foreach ($invoiceMaster->details as $detail) {

                $revenueCredit = array_merge($commonData, [
                    'chart_of_account_id' => $detail->item->revenue_coa_id,
                    'narration' => $narration,
                    'credit' => $detail->net_amount,
                ]);
                Journal::create($revenueCredit);

                if ($detail->item->cogs_coa_id) {
                    $cogsDebit = array_merge($commonData, [
                        'chart_of_account_id' => $detail->item->cogs_coa_id,
                        'narration' => $narration,
                        'debit' => $detail->cost_amount,
                    ]);
                    Journal::create($cogsDebit);

                    $purchaseCredit = array_merge($commonData, [
                        'chart_of_account_id' => $detail->item->purchase_coa_id,
                        'narration' => $narration,
                        'credit' => $detail->cost_amount,
                    ]);
                    Journal::create($purchaseCredit);
                }
            }




            $this->invoiceMasterService->updateIsPosted($invoiceMaster->id, 1);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Posting successfully.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    function validateStockQuantities(Request $request)
    {
        $itemCount = count($request->item_id);

        for ($i = 0; $i < $itemCount; $i++) {
            $checkStock = $request->check_stock_qty[$i] ?? false;

            if ($checkStock) {
                $requestedQty = $request->quantity[$i] ?? 0;
                $availableQty = $request->stock_quantity[$i] ?? 0;

                if ($requestedQty > $availableQty) {
                    return response()->json([
                        'success' => false,
                        'message' => "Item out of stock at row " . ($i + 1),
                    ], 500);
                }
            }
        }

        // Return null or true to indicate validation passed
        return null;
    }
}
