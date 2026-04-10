<?php

namespace App\Http\Controllers\Inventory;

use App\Models\Startup\User;
use Illuminate\Http\Request;
use App\Models\Startup\Party;
use App\Models\Startup\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Inventory\InvoiceMaster;

class QuotationController extends Controller
{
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
                    ->whereNot('status', 'revised')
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
                        return view('inventory.quotations.partials.actions', compact('row'))->render();
                    })



                    ->rawColumns(['action', 'status']) // Mark these columns as raw HTML
                    ->make(true);
            }

            return view('inventory.quotations.index', compact('customers', 'agents'));
        } catch (\Exception $e) {
            return back()->with('flash-danger', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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

            return view('inventory.quotations.show', compact('data', 'detailsGroupByServices', 'company'));
        } catch (\Exception $e) {
            // Return a JSON response with an error message
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }

    /**
     * Generate a PDF for the specified resource.
     */
    public function pdf($id, $download = null)
    {
        try {
            $data = InvoiceMaster::with('details')->find($id);
            $detailsGroupByService = $data->details->groupBy('service_type_id');
            $company = Company::first();

            $pdf = Pdf::loadView('inventory.quotations.pdf', compact('data', 'company', 'detailsGroupByService'));

            if ($download) {
                return $pdf->download('quotation_' . $data->invoice_no . '.pdf');
            }

            return $pdf->stream();

            // return view('inventory.quotations.pdf', compact('data','company'));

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

    // public function pdf($boq_id,$download = null)
    // {
    //     $data = InvoiceMaster::with('details.serviceType')->find($boq_id);

    //     if(!$data)
    //     {
    //         return redirect()->back()->with('error', 'BOQ not found.');
    //     }

    //     $groupedDetails  = $data->details->groupBy(function($detail){
    //         return $detail->serviceType->name;
    //     });


    //     $pdf = PDF::loadView('inventory.quotations.pdf',[
    //         'data' => $data,
    //         'groupedDetails' => $groupedDetails,
    //         'company' => Company::first(),
    //     ]);

    //     // return $pdf->stream();

    //     return view('inventory.boqs.pdf',[
    //         'data' => $data,
    //         'company' => Company::first(),
    //         'groupedDetails' => $groupedDetails,
    //     ]);

    // }
}
