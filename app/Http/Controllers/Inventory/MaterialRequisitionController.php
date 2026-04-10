<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\InvoiceDetail;
use App\Models\Inventory\InvoiceMaster;
use Illuminate\Support\Facades\Validator;

use App\Models\Inventory\Item;
use App\Models\Startup\Party;



class MaterialRequisitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        

        try{
            if ($request->ajax()) {
                $data = InvoiceMaster::ofType('MR')->get();
    
                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column

                    

                    ->addColumn('action', function ($row) {
                        $btn = '
                            <div class="d-flex align-items-center col-actions">
                                <div class="dropdown">
                                    <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
                                        <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="'.route('material-requisition.edit', $row->id).'" class="dropdown-item">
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
    
            return view('inventory.material_requisitions.index');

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
        return view('inventory.material_requisitions.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Start a transaction
        DB::beginTransaction();
        if(!$request->has('item_id'))
        {
            return response()->json([
                'success' => false,
                'message' => "Atleast One Item is Required",
            ], 400);
        }
        

        try {

            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'item_id.*' => 'required',
                'quantity.*' => 'required',
            ]);


            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }

            $type = 'MR';
            $invoice_no = InvoiceMaster::generateInvoiceNo($type);
            
            $invoiceMaster = InvoiceMaster::create([
                'date' => $request->date,
                'type' => $type,
                'invoice_no' => $invoice_no,
                'total_quantity' => $request->total_quantity,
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
                'invoice_master_id' => $invoiceMaster->id,
                'date'              => $invoiceMaster->date,
                'type'              => $invoiceMaster->type,
                'invoice_no'        => $invoiceMaster->invoice_no,
                
                'item_id'           => $request->item_id[$i],
                'quantity'          => $request->quantity[$i],
            ]); 
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $items = Item::all();
        try {
            $data = InvoiceMaster::findOrFail($id);
            
            return view('inventory.material_requisitions.edit', compact('items','data'));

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

        if(!$request->has('item_id'))
        {
            return response()->json([
                'success' => false,
                'message' => "Atleast One Item is Required",
            ], 400);
        }

        try {

            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'item_id.*' => 'required',
                'quantity.*' => 'required',
            ]);


            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }

            $invoiceMaster = InvoiceMaster::find($id);
            
            $invoiceMaster->update([
                'date' => $request->date,
                'total_quantity' => $request->total_quantity,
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
}
