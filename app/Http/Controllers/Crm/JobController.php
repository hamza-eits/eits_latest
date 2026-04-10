<?php

namespace App\Http\Controllers\Crm;

use Carbon\Carbon;
use App\Models\Crm\Job;
use App\Models\Crm\JobRole;
use App\Models\Startup\User;
use Illuminate\Http\Request;
use App\Models\Crm\JobStatus;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use App\Models\Accounting\ChartOfAccount;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {


        try {
            if ($request->ajax()) {
                $data = Job::all();

                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column
                    ->addColumn('customer', fn($row) => $row->customer->business_name ?? 'N/A')

                    ->addColumn('jobStatus', function ($row) {
                        return '<span class="' . $row->jobStatus->style_class . '">' . $row->jobStatus->name . '</span>';
                    })

                    ->addColumn('completionStatus', function ($row) {
                        if ($row->end_date != null && $row->jobStatus->id === 2) {
                            return $this->compareDateWithToday($row->end_date);
                        } else {
                            return '-';
                        }
                    })

                    ->addColumn('boq_no', fn($row) => $row->boq->invoice_no)
                    ->addColumn('sale_invoice_no', fn($row) => $row->saleInvoice->invoice_no ?? '')

                    ->addColumn('action', function ($row) {
                        $btn = '
                            <div class="d-flex align-items-center col-actions">
                                <div class="dropdown">
                                    <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
                                        <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="' . route('job.edit', $row->id) . '" class="dropdown-item">
                                                <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a href="' . route('job.show', $row->id) . '" class="dropdown-item">
                                                <i class="bx bx-show font-size-16 text-primary me-1"></i> View
                                            </a>
                                        </li>
                                         <li>
                                            <a href="javascript:void(0)" onclick="deleteBrand(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-trash font-size-16 text-danger me-1"></i> Delete
                                            </a>
                                        </li>
                                       
                                       
                                    </ul>
                                </div>
                            </div>';


                        return $btn;
                    })


                    ->rawColumns(['action', 'jobStatus', 'completionStatus']) // Mark these columns as raw HTML
                    ->make(true);
            }

            return view('crm.jobs.index');
        } catch (\Exception $e) {

            return back()->with('flash-danger', $e->getMessage());
        }
    }

    private function compareDateWithToday($date)
    {
        $endDate = Carbon::parse($date);
        $today = Carbon::today();
        if ($today->lt($endDate)) {
            $daysLeft = $today->diffInDays($endDate);
            $statusText = '<span class="badge badge-pill badge-soft-success font-size-11">' . $daysLeft . ' days left</span>';
        } elseif ($today->gt($endDate)) {
            $daysPassed = $today->diffInDays($endDate);
            $statusText = '<span class="badge badge-pill badge-soft-danger font-size-11">' . $daysPassed . ' days passed</span>';
        } else {
            $statusText = '<span class="badge badge-pill badge-soft-warning font-size-11">Ends today</span>';
        }

        return $statusText;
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
    public function show(string $id)
    {
        $job = Job::with(['jobMembers', 'jobExpenses', 'jobActivities'])->find($id);

        $data = [
            'total_net_amount' => $job->saleInvoice->total_net_amount,
            'total_cost_amount' => $job->saleInvoice->total_cost_amount,
            'job_expense_amount' => $job->jobExpenses->sum('amount'),
            'margin' => $job->saleInvoice->total_margin_amount - $job->jobExpenses->sum('amount'),
        ];


        return view('crm.jobs.show', compact('job', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $job = Job::find($id);

        if (!Gate::allows('can-update-job', $job)) {
            return redirect()->back()->with('flash-danger', 'You do not have permission to edit this job.');
        }

        $members = User::all();
        $jobStatuses = JobStatus::all();
        $jobRoles = JobRole::all();

        $chartOfAccounts = ChartOfAccount::where('parent_id', '512000')
            ->where('level', 4)
            ->get();



        return view('crm.jobs.edit', compact('job', 'jobStatuses', 'chartOfAccounts', 'jobRoles', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        // Validate the request data
        $validator = Validator::make($request->all(), [
            'start_date' => 'required',
            'job_status_id' => 'required',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }


        $data = $request->all(); // storing request data in array

        $start_date = Carbon::parse($request->start_date);
        $end_date = $request->end_date ? Carbon::parse($request->end_date) : null;

        if ($end_date) {
            $data['no_of_days'] = $start_date->diffInDays($end_date);
        } else {
            $data['no_of_days'] = null;
        }


        try {
            $job = Job::findOrFail($id);

            // restrict users other than admin to change editor
            if (!auth()->user()->hasRole(['admin'])) {
                $data['editor_id'] = $job->editor_id;
            }

            $job->update($data);

            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Job Update successfully.',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack(); // Rollback the transaction if there is an error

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
        dd($id);
    }
}
