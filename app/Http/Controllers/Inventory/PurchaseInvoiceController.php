<?php

namespace App\Http\Controllers\Inventory;

use App\Models\Startup\Tax;
use App\Models\Startup\Unit;
use Illuminate\Http\Request;
use App\Models\Startup\Brand;
use App\Models\Startup\Party;

use App\Models\Inventory\Item;
use App\Models\Startup\Category;
use Yajra\DataTables\DataTables;
use App\Models\Accounting\Journal;
use App\Models\Inventory\ItemType;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\InvoiceMasterService;
use App\Models\Inventory\InvoiceDetail;
use App\Models\Inventory\InvoiceMaster;
use Illuminate\Support\Facades\Validator;

class PurchaseInvoiceController extends Controller
{
    protected $invoiceMasterService;

    public function __construct(InvoiceMasterService $invoiceMasterService)
    {
        $this->invoiceMasterService = $invoiceMasterService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {


        try {
            if ($request->ajax()) {
                $data = InvoiceMaster::ofType('PI')
                    ->orderBy('date', 'desc')
                    ->orderBy('id', 'desc')
                    ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column

                    ->addColumn('supplier_name', function ($row) {
                        return $row->supplier->business_name ?? 'N/A';
                    })

                    ->addColumn('action', function ($row) {
                        return view('inventory.purchase_invoices.actions', compact('row'))->render();
                    })


                    ->rawColumns(['action']) // Mark these columns as raw HTML
                    ->make(true);
            }

            return view('inventory.purchase_invoices.index');
        } catch (\Exception $e) {

            return back()->with('flash-danger', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::where('item_type_id', 2)->get();
        $taxes = Tax::all();
        $suppliers = Party::where('party_type', 'supplier')->get();

        $categories = Category::all();
        $brands = Brand::all();
        $taxes = Tax::all();
        $units = Unit::all();
        $itemTypes = ItemType::all();
        $revenueAccounts = Item::getRevenueAccounts();
        $purchaseAccounts = Item::getPurchaseAccounts();
        $cogsAccounts = Item::getCogsAccounts();

        return view('inventory.purchase_invoices.create', compact(
            'items',
            'taxes',
            'suppliers',
            'categories',
            'brands',
            'taxes',
            'units',
            'itemTypes',
            'revenueAccounts',
            'purchaseAccounts',
            'cogsAccounts',
        ));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Start a transaction
        DB::beginTransaction();

        try {

            $validator = $this->validateRequest($request);


            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }

            $type = 'PI';
            $invoice_no = InvoiceMaster::generateInvoiceNo($type);

            $invoiceMaster = InvoiceMaster::create([
                'date' => $request->date,
                'type' => $type,
                'invoice_no' => $invoice_no,
                'reference_no' => $request->reference_no,
                'supplier_id' => $request->supplier_id,
                'total_quantity' => $request->total_quantity,
                'total_gross_amount' => $request->total_gross_amount,
                'total_net_amount' => $request->total_net_amount,
                'total_tax_amount' => $request->total_tax_amount,
                'grand_total' => $request->grand_total,
            ]);

            $this->createInvoiceDetails($request, $invoiceMaster);

            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Purchase Invoice added successfully.',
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


    private function createInvoiceDetails(Request $request, $invoiceMaster)
    {
        for ($i = 0; $i < count($request->item_id); $i++) {
            $invoiceDetail = InvoiceDetail::create([
                'invoice_master_id'     => $invoiceMaster->id,
                'date'                  => $invoiceMaster->date,
                'type'                  => $invoiceMaster->type,
                'invoice_no'            => $invoiceMaster->invoice_no,

                'item_id'               => $request->item_id[$i],
                'quantity'              => $request->quantity[$i],
                'purchase_unit_price'   => $request->purchase_unit_price[$i],
                'cost_unit_price'       => $request->cost_unit_price[$i],
                'gross_amount'          => $request->gross_amount[$i],
                'net_amount'            => $request->net_amount[$i],
                'tax_type'              => $request->tax_type[$i],
                'tax_rate'              => $request->tax_rate[$i],
                'tax_amount'            => $request->tax_amount[$i],
                'total'                 => $request->total[$i],
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $data = InvoiceMaster::findOrFail($id);

            return view('inventory.purchase_invoices.show', compact('data'));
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
    public function edit($id)
    {
        $items = Item::all();
        $taxes = Tax::all();
        $suppliers = Party::where('party_type', 'supplier')->get();
        try {
            $data = InvoiceMaster::findOrFail($id);

            return view('inventory.purchase_invoices.edit', compact('items', 'taxes', 'suppliers', 'data'));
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
    public function update(Request $request, $id)
    {
        // Start a transaction
        DB::beginTransaction();

        try {

            $validator = $this->validateRequest($request);


            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }
            $invoiceMaster = InvoiceMaster::find($id);

            $invoiceMaster->update([
                'date' => $request->date,
                'reference_no' => $request->reference_no,
                'supplier_id' => $request->supplier_id,
                'total_quantity' => $request->total_quantity,
                'total_gross_amount' => $request->total_gross_amount,
                'total_net_amount' => $request->total_net_amount,
                'total_tax_amount' => $request->total_tax_amount,
                'grand_total' => $request->grand_total,
            ]);

            $invoiceMaster->details()->delete();

            $this->createInvoiceDetails($request, $invoiceMaster);

            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Purchase Invoice added successfully.',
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
                'message' => 'Purchase Invoice Delete successfully.',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();  // Rollback the transaction if there is an error

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    /*
    public function posting($id)
    {
        
        DB::beginTransaction();
        try{
            $invoiceMaster = InvoiceMaster::findOrFail($id);
            
            // $netAmount  = $invoiceMaster->net_amount;
            // $taxAmount = $invoiceMaster->total_tax_amount;
            
            $grandTotal = $invoiceMaster->grand_total;

            $commonData = [
                'date' => $invoiceMaster->date,
                'voucher_no' => $invoiceMaster->invoice_no,
                'type' => $invoiceMaster->type,
                'supplier_id' => $invoiceMaster->supplier_id,
                'invoice_master_id' => $invoiceMaster->id,
                'created_by' => Auth::user()->id,
                'created_at' => now()
            ];
            $narration = 'Stock Purchased (Ref.) INV# '.$invoiceMaster->reference_no;
        
            $inventoryDebit = array_merge($commonData, [
                'chart_of_account_id' => config('coa.inventory_raw_material'),
                'narration' => $narration,
                'debit' => $grandTotal,
            ]);
            Journal::create($inventoryDebit);
        
            $accountsPayableCredit = array_merge($commonData, [
                'chart_of_account_id' => config('coa.ap_suppliers'),
                'narration' => $narration,
                'credit' => $grandTotal,
            ]);
            Journal::create($accountsPayableCredit);

            $this->invoiceMasterService->updateIsPosted($invoiceMaster->id,1);
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Posting successfully.',
            ],200);

        }catch(\Exception $e){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
       

        
    }
    */

    public function posting($id)
    {

        DB::beginTransaction();
        try {
            $invoiceMaster = InvoiceMaster::with(['details' => function ($q) {
                $q->with('item');
            }])->find($id);
            /**
             * Invoice items
             * 1) Item-1 | qty:1 | purchase@100:100 | inputTax@5% :5  | netTotal: 100 | grandTotal: 105 
             * 2) Item-2 | qty:1 | purchase@200:200 | inputTax@5% :10 | netTotal: 200 | grandTotal: 210
             * 
             * apSupplier Credit: 315
             * inputTax: 15
             * Journal Entry for Purchase Stock:
             * 
             *  - Loop through each invoice item to process the following:
             *    - Retrieve `purchase_coa_id` (Chart of Accounts ID) associated with the item.
             *    - Save the net purchase amount in the journals.
             *    - Record the tax paid as recoverable (i.e., input tax that can be claimed back).
             * 
             * Note: The tax paid is considered recoverable, and should be accounted for accordingly in the journal entries.
             */


            $apSupplier   = $invoiceMaster->grand_total;
            $inputTax    = $invoiceMaster->total_tax_amount;


            $commonData = [
                'date' => $invoiceMaster->date,
                'voucher_no' => $invoiceMaster->invoice_no,
                'type' => $invoiceMaster->type,
                'supplier_id' => $invoiceMaster->supplier_id,
                'invoice_master_id' => $invoiceMaster->id,
                'created_by' => Auth::user()->id,
                'created_at' => now()
            ];
            $narration = 'Stock Purchased (Ref.) INV# ' . $invoiceMaster->reference_no;


            //journal Entry of Purchase Item wise
            foreach ($invoiceMaster->details as $detail) {
                $inventoryDebit = array_merge($commonData, [
                    'chart_of_account_id' => $detail->item->purchase_coa_id,
                    'narration' => $narration . ' ,' . $detail->item->name . '- qty: ' . $detail->quantity,
                    'debit' => $detail->net_amount,
                ]);
                Journal::create($inventoryDebit);
            }

            //input tax 
            $inputTaxDebit = array_merge($commonData, [
                'chart_of_account_id' => config('coa.ar_input_tax'),
                'narration' => $narration,
                'debit' => $inputTax,
            ]);
            Journal::create($inputTaxDebit);

            //account payable
            $accountsPayableCredit = array_merge($commonData, [
                'chart_of_account_id' => config('coa.ap_suppliers'),
                'narration' => $narration,
                'credit' => $apSupplier,
            ]);
            Journal::create($accountsPayableCredit);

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


    private function validateRequest(Request $request)
    {
        return Validator::make($request->all(), [
            'supplier_id' => 'required',
            'reference_no' => 'required',
            'date' => 'required',
            'item_id.*' => 'required',
            'quantity.*' => 'required',
            'unit_price.*' => 'required',
        ]);
    }
}
