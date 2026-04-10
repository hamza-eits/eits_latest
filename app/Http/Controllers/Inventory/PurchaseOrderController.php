<?php

namespace App\Http\Controllers\Inventory;

use App\Models\Startup\Tax;
use Illuminate\Http\Request;
use App\Models\Startup\Party;
use App\Models\Inventory\Item;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Accounting\Journal;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory\InvoiceDetail;
use App\Models\Inventory\InvoiceMaster;
use App\Services\InvoiceMasterService;
use Illuminate\Support\Facades\Validator;

class PurchaseOrderController extends Controller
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
        

        try{
            if ($request->ajax()) {
                $data = InvoiceMaster::ofType('PO')->get();
    
                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column

                    ->addColumn('supplier_name', function($row){
                        return $row->supplier->business_name ?? 'N/A';
                    })
                   

                    ->addColumn('action', function ($row) {
                        
                       
                        $btn = '
                            <div class="d-flex align-items-center col-actions">
                                <div class="dropdown">
                                    <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
                                        <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="'.route('purchase-order.show', $row->id).'" class="dropdown-item">
                                                <i class="bx bx-show font-size-16 text-primary me-1"></i> View
                                            </a>
                                        </li>
                                        <li>
                                            <a href="'.route('purchase-order.edit', $row->id).'" class="dropdown-item">
                                                <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" onclick="deletePurchaseOrder(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-trash font-size-16 text-danger me-1"></i> Delete
                                            </a>
                                        </li>
                                       
                                    
                                    </ul>
                                </div>
                            </div>';
                        
    
                   
                    return $btn;
                   
                    })
    
                    ->rawColumns(['action']) // Mark these columns as raw HTML
                    ->make(true);
            }
    
            return view('inventory.purchase_orders.index');

        }catch (\Exception $e){

            return back()->with('flash-danger', $e->getMessage());
        }
        
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::all();
        $taxes = Tax::all();
        $suppliers = Party::where('party_type','supplier')->get();
        return view('inventory.purchase_orders.create', compact('items','taxes','suppliers'));
    }

   
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Start a transaction
        DB::beginTransaction();

        try {

            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'supplier_id' => 'required',
                'item_id.*' => 'required',
                'quantity.*' => 'required',
                'unit_price.*' => 'required',
            ]);


            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }

            $type = 'PO';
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

            DB::commit();// Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Purchase Order added successfully.',
            ],200);
        

            
        } catch (\Exception $e) {
    
            DB::rollBack();// Rollback the transaction if there's an error

            // Return a JSON response with an error message
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
        
        
    }

    private function createInvoiceDetails(Request $request, $invoiceMaster)
    {
        for($i=0; $i<count($request->item_id); $i++)
        {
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
            
            return view('inventory.purchase_orders.show', compact('data'));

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
        $suppliers = Party::where('party_type','supplier')->get();
        try {
            $data = InvoiceMaster::findOrFail($id);
            
            return view('inventory.purchase_orders.edit', compact('items','taxes','suppliers','data'));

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

            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'supplier_id' => 'required',
                'item_id.*' => 'required',
                'quantity.*' => 'required',
                'unit_price.*' => 'required',
            ]);


            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }

            $type = 'PO';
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

            DB::commit();// Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Purchase Order added successfully.',
            ],200);
        

            
        } catch (\Exception $e) {
    
            DB::rollBack();// Rollback the transaction if there's an error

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
    public function destroy(string $id)
    {
        //
    }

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

        
            $inventoryDebit = array_merge($commonData, [
                'chart_of_account_id' => config('coa.inventory_raw_material'),
                'narration' => 'Stock Purchased',
                'debit' => $grandTotal,
            ]);
            Journal::create($inventoryDebit);
        
            $accountsPayableCredit = array_merge($commonData, [
                'chart_of_account_id' => config('coa.ap_suppliers'),
                'narration' => 'Stock Purchased',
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
}
