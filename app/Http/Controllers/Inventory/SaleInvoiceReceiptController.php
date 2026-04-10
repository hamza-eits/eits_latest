<?php

namespace App\Http\Controllers\Inventory;

use Illuminate\Http\Request;
use App\Models\Accounting\Journal;
use App\Models\Accounting\Voucher;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory\InvoiceMaster;
use App\Models\Accounting\ChartOfAccount;
use App\Services\InvoiceMasterService;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Stmt\TryCatch;

class SaleInvoiceReceiptController extends Controller
{
    protected $invoiceMasterService;
    
    public function __construct(InvoiceMasterService $invoiceMasterService)
    {
        $this->invoiceMasterService = $invoiceMasterService;
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        DB::beginTransaction();
        try {
                // Your code here
                $id = $request->invoice_master_id;

                $data = InvoiceMaster::find($id);
                $chartOfAccounts = ChartOfAccount::whereIn('category',['cash','bank','card'])->get();
                
                $receivedAmount = Voucher::where('invoice_master_id',$id)
                ->whereIn('code',['BR','CR'])
                ->sum('total_amount') ?? 0;
            
                $balanceAmount = $data->grand_total - $receivedAmount;    


                $receivingVouchers = Voucher::where('invoice_master_id',$id)
                ->whereIn('code',['BR','CR'])
                ->get();
                
                return view('inventory.sale_invoice_receipts.create', 
                    compact('chartOfAccounts','data','receivedAmount','balanceAmount','receivingVouchers') 
            );
        
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            // Handle the exception
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        DB::beginTransaction();


        // Validate the request data
        $validator = Validator::make($request->all(), [
            'sale_invoice_id' => 'required',
            'chart_of_account_id' => 'required',
            'paying_amount' => 'required',
            

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        try {

            
            $saleInvoice = InvoiceMaster::find($request->sale_invoice_id);

            $voucher_type = DB::table('voucher_types')->where('code',$request->voucher_type)->first();

            $newVoucherNo =  Voucher::generateVoucherNo( $voucher_type->code);

            $data = [
                'date' => $request->date,
                'chart_of_account_id' => $request->chart_of_account_id,
                'voucher_no' => $newVoucherNo,
                'code' => $voucher_type->code,
                'type' => $voucher_type->name,
                'narration' => $request->narration,
                'total_amount' => $request->paying_amount,
                'invoice_master_id' => $saleInvoice->id,

                'created_by' => Auth::user()->id,
            ];
            $voucher = Voucher::create($data);

            $this->detailAndJounralEntry($request, $voucher);
            
            $message = 'Receipt Created successfully.';
            if($request->balance_amount == 0){
                $this->invoiceMasterService->knockOffInvoice($saleInvoice->id);
                $message = 'Receipt Created successfully and Invoice is knocked off.';
            }

            DB::commit();// Commit the transaction

            

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => $message,
            ],200);


        } catch (\Exception $e) {
          
            DB::rollBack(); // Rollback the transaction if there is an error
 
            // Return a JSON response with an error message
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }

        
    }


    public function detailAndJounralEntry(Request $request, $voucher)
    {
        $common = [
            'voucher_id' => $voucher->id,    
            'customer_id' => $request->customer_id,
            'invoice_master_id' => $voucher->invoice_master_id,
            
            'voucher_no' => $voucher->voucher_no,
            'type' => $voucher->code,
            
            'date' => $voucher->date,
            'narration' => $request->narration,
        
            'created_at' => now(),
            'updated_at' => NULL,
            'created_by' => Auth::user()->id,
        ];

        $debit =array_merge($common,[
            'chart_of_account_id' => $request->chart_of_account_id,
            'reference_no' => $request->reference_no,
            'debit' => $request->paying_amount,
        ]);
        DB::table('voucher_details')->insert($debit);

         unset($debit['reference_no']);  // Remove reference_no for journals
         DB::table('journals')->insert($debit);

        $credit = array_merge($common,[
            'chart_of_account_id' => config(('coa.ar_customers')),
            'reference_no' => $request->reference_no,
            'credit' => $request->paying_amount,
        ]);
        DB::table('voucher_details')->insert($credit);

        unset($credit['reference_no']);  // Remove reference_no for journals
        DB::table('journals')->insert($credit);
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
    public function edit(string $id)
    {
        //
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
    public function destroy(string $id)
    {
        //
    }
}
