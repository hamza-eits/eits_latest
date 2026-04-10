<?php

namespace App\Http\Controllers\Inventory;

use Exception;
use Carbon\Carbon;
use App\Models\Crm\Job;
use App\Models\Startup\Tax;
use App\Models\Startup\User;
use App\Services\BoqService;
use Illuminate\Http\Request;
use App\Models\Startup\Party;
use App\Models\Inventory\Item;
use App\Models\Startup\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\Datatables\Datatables;
use App\Models\Crm\CustomerTerms;
use Illuminate\Support\Facades\DB;
use App\Models\Startup\ServiceType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory\InvoiceDetail;
use App\Models\Inventory\InvoiceMaster;
use Illuminate\Support\Facades\Validator;

class BoqController extends Controller
{
    protected $boqService;

    public function __construct(BoqService $boqService)
    {
        $this->boqService = $boqService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $customers = Party::where('party_type', 'customer')->get();
        $agents = User::getUserList();

        try {
            if ($request->ajax()) {
                $query = InvoiceMaster::ofType('BOQ')
                    ->when(isset($request->filter_min_amount), function ($query) use ($request) {
                        return $query->where('grand_total', '>=', $request->filter_min_amount);
                    })
                    ->when(isset($request->filter_max_amount), function ($query) use ($request) {
                        return $query->where('grand_total', '<=', $request->filter_max_amount);
                    })
                    ->when(isset($request->filter_status), function ($query) use ($request) {
                        return $query->where('status', $request->filter_status);
                    })
                    ->when(isset($request->filter_start_date), function ($query) use ($request) {
                        return $query->where('date', '>=', $request->filter_start_date);
                    })
                    ->when(isset($request->filter_end_date), function ($query) use ($request) {
                        return $query->where('date', '<=', $request->filter_end_date);
                    })
                    ->when($request->filter_customer_id, fn($q) => $q->where('customer_id', $request->filter_customer_id))
                    ->when($request->filter_agent_id, fn($q) => $q->where('agent_id', $request->filter_agent_id))
                    ->whereNot('status', 'revised') // exclude revised records
                    ->orderByDesc('date')
                    ->orderByDesc('id');


                $data = $query->orderBy('date', 'desc')->get();


                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column

                    ->addColumn('customer_name', function ($row) {
                        return $row->customer->business_name ?? 'N/A';
                    })
                    ->addColumn('agent', function ($row) {
                        return $row->agent->name ?? 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        $statusClass = null;
                        if ($row->status == 'approved')
                            $statusClass = 'text-success';
                        else
                            $statusClass = 'text-danger';

                        return '<span class="' . $statusClass . '">' . ucfirst($row->status) . '</span>';
                    })




                    ->addColumn('action', function ($row) {
                        return view('inventory.boqs.partials.actions', compact('row'))->render();
                    })

                    ->rawColumns(['action', 'status']) // Mark these columns as raw HTML
                    ->make(true);
            }

            return view('inventory.boqs.index', compact('customers', 'agents'));
        } catch (\Exception $e) {
            return back()->with('flash-danger', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        $agents = User::getUserList();

        $taxes = Tax::orderBy('id', 'desc')->get();
        $customers = Party::where('party_type', 'customer')->get();

        $customerTerms = CustomerTerms::where('is_active', 1)->get();

        $serviceTypes = ServiceType::all();

        $data = new InvoiceMaster;
        $data->reference_no = InvoiceMaster::nextBoqReferenceNo(); // get next reference no for new boq


        $itemList = Item::all();
        $items = [];
        foreach ($itemList as $item) {

            $items[] = [
                'id' => $item->id,
                'name' => $item->name,
                'imageWithPath' => asset('build/img/items/' . $item->image),
                'stockQtyCheck' => $item->check_stock_qty,
                'stockQty' => ($item->check_stock_qty == 1) ? InvoiceDetail::stockQty($item->id) : 0,
                'unitCost' => InvoiceDetail::getItemMaxStockPurchaseFIFO($item->id)['maxPurchase'],
            ];
        }




        return view('inventory.boqs.create', compact('items', 'serviceTypes', 'taxes', 'customers', 'customerTerms', 'data', 'agents'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Start a transaction
        DB::beginTransaction();

        try {

            // on validation fail it will throw exception
            $this->boqService->validateRequest($request);

            $invoiceMaster = $this->boqService->createOrUpdateBoqInvoiceMaster($request, null);

            $this->boqService->createBoqInvoiceDetails($request, $invoiceMaster);

            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'BOQ added successfully.',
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
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $data = InvoiceMaster::with('details')->find($id);

            $detailsGroupByServices = $data->details->groupBy('service_type_id');

            $company = Company::first();

            $boqAllVersions = InvoiceMaster::where('invoice_no', $data->invoice_no)
                ->where('type', 'BOQ')
                ->orderBy('version_no', 'asc')
                ->get();

            return view('inventory.boqs.show', compact('data', 'detailsGroupByServices', 'company', 'boqAllVersions'));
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
        $agents = User::getUserList();
        $taxes = Tax::orderBy('id', 'desc')->get();
        $customers = Party::where('party_type', 'customer')->get();
        $customerTerms = CustomerTerms::where('is_active', 1)->get();
        $serviceTypes = ServiceType::all();
        $itemList = Item::all();
        $items = [];
        foreach ($itemList as $item) {

            $items[] = [
                'id' => $item->id,
                'name' => $item->name,
                'model' => $item->model,
                'imageWithPath' => asset('build/img/items/' . $item->image),
                'stockQtyCheck' => $item->check_stock_qty,
                'stockQty' => InvoiceDetail::stockQty($item->id),
                'unitCost' => InvoiceDetail::getItemMaxStockPurchaseFIFO($item->id)['maxPurchase'],
            ];
        }

        try {
            $data = InvoiceMaster::with(['details'])->find($id);

            return view('inventory.boqs.edit', compact('items', 'serviceTypes', 'taxes', 'customers', 'data', 'customerTerms', 'agents'));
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
     
        // dd($request->all());
        // Start a transaction
        DB::beginTransaction();
        try {

            // on validation fail it will throw exception
            $this->boqService->validateRequest($request);

            $invoiceMaster =  $this->boqService->createOrUpdateBoqInvoiceMaster($request, $id);

            $invoiceMaster->details()->delete();

            $this->boqService->createBoqInvoiceDetails($request, $invoiceMaster);

            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'BOQ Update successfully.',
                'sale_invoice_id' => $saleInvoice->id ?? ''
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
    public function destroy(string $id)
    {
        try {
            $boq = InvoiceMaster::find($id);

            $boqHasInvoice = $boq->referenceSaleInvoice;

            if ($boqHasInvoice) {
                throw new Exception('Boq is attached with Invoice :' . $boq->referenceSaleInvoice->invoice_no);
            } else {

                $boq->details()->delete();
                $boq->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'BOQ added successfully.',
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }





    public function createSaleInvoice($boq_id)
    {
        try {

            $invoiceMasterBoq = InvoiceMaster::with(['details'])->find($boq_id);


            $data = $this->boqService->prepareSaleInvoiceDetail($invoiceMasterBoq);
            // get latest material cost
            $materialCost = array_sum(array_column($data, 'cost_amount'));
            //send new cost and prepare invoice summary
            $summaryData = $this->boqService->prepareSaleInvoiceSummary($invoiceMasterBoq, $materialCost);


            return view('inventory.boqs.create_sale_invoice', compact('invoiceMasterBoq', 'data', 'summaryData'));
        } catch (\Exception $e) {
            // Return a JSON response with an error message
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }

    public function storeSaleInvoice(Request $request)
    {
        $request->validate([
            'isOutOfStock.*' => 'required|in:0',
        ], [
            'isOutOfStock.in' => 'Item Out of Stock'
        ]);

        DB::beginTransaction();
        try {

            //Find Boq invoice master  
            $boq = InvoiceMaster::find($request->invoice_master_boq_id);
            //send boq as object to replicate plus request data
            $saleInvoice = $this->boqService->createSaleInvoiceMasterFromBoq($request, $boq);
            //create sale invoice details
            $this->boqService->createSaleInvoiceDetails($request, $saleInvoice);
            //connect boq and sale invoice    
            $this->boqService->syncBoqAndSaleInvoice($boq->id, $saleInvoice->id);
            //create a job
            $this->createJob($saleInvoice, $boq->id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale Invoice Created Successfully.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function createJob($saleInvoice, $boq_id)
    {
        $job_no = Job::generateJobNo();
        Job::create([
            'job_no' => $job_no,
            'start_date' => date('Y-m-d'),
            'customer_id' => $saleInvoice->customer_id,
            'boq_id' => $boq_id,
            'sale_invoice_id' => $saleInvoice->id,
            'job_status_id' => 1
        ]);
    }

    public function replicateRecord($id)
    {
        /**
         * creating a detail replica of Boq
         * changes in InvoiceMaster
         *  - invoice_no (new invoice no)
         *  - date(today)
         *  - due_date (null)
         *  - customer_id (null)
         *  - status : pending
         *  - reference_boq_id (null)
         *  - reference_sale_invoice_id (null)
         *  - all flags set to 0
         *  - created_at (set to now)
         *  - created_by (current user)
         * 
         * Changes in InvoiceDetail
         *  - invoice_master_id
         *  - date
         *  - invoice_no
         *  - cost_unit_price (according to current inventroy)
         *  - unit_margin_amount (according to current inventroy)
         *  - cost_amount 
         *  - margin_amount
         * Note: Cost and margin will be calculated accoring to inventory 
         */


        try {
            DB::beginTransaction();

            $boq = InvoiceMaster::with('details')->find($id);

            $invoiceMaster = $boq->replicate();

            $type = 'BOQ';

            $invoiceMaster->invoice_no = InvoiceMaster::generateInvoiceNo($type);
            $invoiceMaster->date = date('Y-m-d');
            $invoiceMaster->due_date = null;
            $invoiceMaster->customer_id = null;
            $invoiceMaster->status = 'pending';
            $invoiceMaster->reference_boq_id = null;
            $invoiceMaster->reference_sale_invoice_id = null;
            $invoiceMaster->tax_filing_id = 0;
            $invoiceMaster->is_tax_filed = 0;
            $invoiceMaster->is_locked = 0;
            $invoiceMaster->is_posted = 0;
            $invoiceMaster->is_knocked_off = 0;
            $invoiceMaster->created_by = Auth::id();
            $invoiceMaster->updated_by = null;
            $invoiceMaster->created_at = now();
            $invoiceMaster->updated_at = null;
            $invoiceMaster->save();

            $totalCostAmount = 0;
            $totalMarginAmount = 0;
            foreach ($boq->details as $boqDetail) {

                $detail = $boqDetail->replicate();

                $unitCost = InvoiceDetail::getItemMaxStockPurchaseFIFO($detail->item_id)['maxPurchase'];
                $quantity                   = $detail->quantity;
                $unitSale                   = $detail->selling_unit_price;
                $unitMargin                 = $unitSale - $unitCost;

                $costAmount                 = $unitCost * $quantity;
                $marginAmount               = $unitMargin * $quantity;

                $detail->invoice_master_id  = $invoiceMaster->id;
                $detail->date               = $invoiceMaster->date;
                $detail->type               = $invoiceMaster->type;
                $detail->invoice_no         = $invoiceMaster->invoice_no;

                $detail->cost_unit_price    = $unitCost;
                $detail->unit_margin_amount = $unitMargin;

                $detail->cost_amount        = $costAmount;
                $detail->margin_amount      = $marginAmount;

                $detail->created_at         = now();

                $detail->save();

                $totalCostAmount   +=  $costAmount;
                $totalMarginAmount +=  $marginAmount;
            }

            //updating the invoice master 
            $invoiceMaster->update([
                'total_cost_amount' => $totalCostAmount,
                'total_margin_amount' => $totalMarginAmount,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'BOQ Recli Successfully.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function reviseRecord($id)
    {

        try {
            DB::beginTransaction();

            $boq = InvoiceMaster::with('details')->find($id);

            $invoiceMaster = $boq->replicate();

            $invoiceMaster->reference_no = $this->getRevisedReferenceNo($boq->reference_no);
            $invoiceMaster->version_no = $boq->version_no + 1;
            $invoiceMaster->status = 'pending';
            $invoiceMaster->created_by = Auth::id();
            $invoiceMaster->created_at = now();
            $invoiceMaster->updated_by = null;
            $invoiceMaster->updated_at = null;
            $invoiceMaster->save();

            $totalCostAmount = 0;
            $totalMarginAmount = 0;
            foreach ($boq->details as $boqDetail) {

                $detail = $boqDetail->replicate();

                $unitCost = InvoiceDetail::getItemMaxStockPurchaseFIFO($detail->item_id)['maxPurchase'];
                $quantity                   = $detail->quantity;
                $unitSale                   = $detail->selling_unit_price;
                $unitMargin                 = $unitSale - $unitCost;

                $costAmount                 = $unitCost * $quantity;
                $marginAmount               = $unitMargin * $quantity;

                $detail->invoice_master_id  = $invoiceMaster->id;
                $detail->date               = $invoiceMaster->date;
                $detail->type               = $invoiceMaster->type;
                $detail->invoice_no         = $invoiceMaster->invoice_no;

                $detail->cost_unit_price    = $unitCost;
                $detail->unit_margin_amount = $unitMargin;

                $detail->cost_amount        = $costAmount;
                $detail->margin_amount      = $marginAmount;

                $detail->created_at         = now();

                $detail->save();

                $totalCostAmount   +=  $costAmount;
                $totalMarginAmount +=  $marginAmount;
            }

            //updating the invoice master 
            $invoiceMaster->update([
                'total_cost_amount' => $totalCostAmount,
                'total_margin_amount' => $totalMarginAmount,
            ]);

            $boq->status = 'revised';
            $boq->is_locked = 1;
            $boq->is_revised = 1;
            $boq->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'BOQ Recli Successfully.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function getRevisedReferenceNo($boqReferenceNo)
    {
        // Expected format: R0 - 25 - 3
        if (preg_match('/R(\d+)\s*-\s*(\d{2})\s*-\s*(\d+)/', $boqReferenceNo, $matches)) {
            $currentVersion = (int) $matches[1];  // Extract 0
            $year = $matches[2];                  // Extract 25
            $number = $matches[3];                // Extract 3

            // Increment the version number
            $newVersion = $currentVersion + 1;

            // Return new revised reference number in same format
            return "R{$newVersion} - {$year} - {$number}";
        }

        // Return as-is if format is invalid
        return $boqReferenceNo;
    }

    public function pdf($boq_id, $download = null)
    {
        $data = InvoiceMaster::with('details.serviceType')->find($boq_id);

        if (!$data) {
            return redirect()->back()->with('error', 'BOQ not found.');
        }

        $groupedDetails  = $data->details->groupBy(function ($detail) {
            return $detail->serviceType->name;
        });


        $pdf = PDF::loadView('inventory.boqs.pdf', [
            'data' => $data,
            'groupedDetails' => $groupedDetails,
            'company' => Company::first(),
        ]);

        return $pdf->stream();

        return view('inventory.boqs.pdf', [
            'data' => $data,
            'company' => Company::first(),
            'groupedDetails' => $groupedDetails,
        ]);
    }

    public function pendingIndex(Request $request)
    {
        // ✅ Only Admin access (recommended)
        if (!auth()->user()->hasRole(['super-admin', 'admin'])) {
            abort(403, 'Unauthorized');
        }


        $customers = Party::where('party_type', 'customer')->get();
        $agents    = User::getUserList();

        try {
            if ($request->ajax()) {

                $query = InvoiceMaster::ofType('BOQ')
                    ->where('status', 'pending')
                    ->when($request->filter_min_amount, fn($q) =>
                        $q->where('grand_total', '>=', $request->filter_min_amount)
                    )
                    ->when($request->filter_max_amount, fn($q) =>
                        $q->where('grand_total', '<=', $request->filter_max_amount)
                    )
                    ->when($request->filter_start_date, fn($q) =>
                        $q->where('date', '>=', $request->filter_start_date)
                    )
                    ->when($request->filter_end_date, fn($q) =>
                        $q->where('date', '<=', $request->filter_end_date)
                    )
                    ->when($request->filter_customer_id, fn($q) =>
                        $q->where('customer_id', $request->filter_customer_id)
                    )
                    ->when($request->filter_agent_id, fn($q) =>
                        $q->where('agent_id', $request->filter_agent_id)
                    )
                    ->orderByDesc('date')
                    ->orderByDesc('id');

                return Datatables::of($query)
                    ->addIndexColumn()

                    ->addColumn('customer_name', function ($row) {
                        return $row->customer->business_name ?? 'N/A';
                    })

                    ->addColumn('agent', function ($row) {
                        return $row->agent->name ?? 'N/A';
                    })

                    ->addColumn('status', function ($row) {
                        return '<span class="text-warning">Pending</span>';
                    })

                    ->addColumn('action', function ($row) {
                        // 🔥 Admin-only approve actions
                        return view('inventory.boqs.partials.actions', compact('row'))->render();
                    })

                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }

            return view('inventory.boqs.pendingboq', compact('customers', 'agents'));

        } catch (\Exception $e) {
            return back()->with('flash-danger', $e->getMessage());
        }
    }
}
