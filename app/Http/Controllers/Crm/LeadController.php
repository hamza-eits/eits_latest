<?php

namespace App\Http\Controllers\Crm;

use App\Models\Crm\Lead;
use App\Models\Crm\Source;
use App\Models\Crm\Status;
use App\Models\Crm\Priority;
use App\Models\Startup\User;
use Illuminate\Http\Request;
use App\Models\Startup\Party;
use App\Services\LeadService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Models\Inventory\InvoiceMaster;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    protected $leadService;
    /**
     * Display a listing of the resource.
     */
    public function __construct(LeadService $leadService)
    {
        $this->leadService = $leadService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $agents = User::getUserList();

        try {
            if ($request->ajax()) {

                // Determine effective user type based on role
                $userType = $user->hasRole('agent') ? 'agent' : 'admin';

                $data = $this->leadService->getFilteredLeads($request, $userType, $user->id);
                $sourceCounts = $this->leadService->getSourceCounts($request, $userType, $user->id);

                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column

                    ->addColumn('date', function ($row) {
                        return date('d-m-Y', strtotime($row->date));
                    })
                    ->addColumn('assigned', function ($row) {
                        return $row->agent->name ?? 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        $statusName = $row->status->name ?? 'N/A';
                        $statusClass = $row->status->style_class ?? 'badge badge-soft-secondary'; // Default class if not set
                        return '<span class="' . $statusClass . '">' . $statusName . '</span>';
                    })
                    ->addColumn('source', function ($row) {
                        return  $row->source->name ?? 'N/A';
                    })
                    ->addColumn('priority', function ($row) {
                        return  $row->priority->name ?? 'N/A';
                    })


                    ->addColumn('action', function ($row) {
                        $btn = '
                            <div class="d-flex align-items-center col-actions">
                                <div class="dropdown">
                                    <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
                                        <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">';


                        $btn .=
                            '<li>
                                            <a href="javascript:void(0)" onclick="editLead(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
                                            </a>
                                        </li>';

                        // if ($row->boqs && $row->boqs->count() > 0) {
                        //     foreach ($row->boqs as $boq) {
                        //         $btn .=
                        //             '<li>
                        //                         <a href="' . route('boq.show', $boq->id) . '" class="dropdown-item">
                        //                             <i class="bx bx-show font-size-16 text-success me-1"></i>' . $boq->invoice_no . '
                        //                         </a>
                        //                     </li>';
                        //     }
                        // }

                        $btn .=
                            '<li>
                                        <a href="javascript:void(0)" onclick="createBoq(' . $row->id . ')" class="dropdown-item">
                                            <i class="bx bx-plus font-size-16 text-warning me-1"></i> BOQ
                                        </a>
                                    </li>';
                        '</ul>
                                </div>
                            </div>';


                        return $btn;
                    })



                    ->rawColumns(['action', 'status', 'source', 'priority']) // Mark these columns as raw HTML
                    ->with('source_counts', $sourceCounts)
                    ->make(true);
            }

            return view('crm.leads.index', [
                'sources' => Source::all(),
                'statuses' => Status::all(),
                'priorities' => Priority::all(),
                'agents' => $agents,
            ]);
        } catch (\Exception $e) {

            return back()->with('flash-danger', $e->getMessage());
        }
    }

    public function store(StoreLeadRequest $request)
    {


        // Start a transaction
        DB::beginTransaction();

        try {

            $phone = $request->input('phone_number');

            if ($this->leadService->phoneNumberExistsInLeads($phone, null)) {

                return response()->json([
                    'success' => false,
                    'message' => 'This Number already Exist',
                ], 500);
            }

            $data = $request->all(); // storing request data in array

            $data['created_by'] = Auth::id();
            Lead::create($data);

            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Lead added successfully.',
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
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        try {
            $data = Lead::findOrFail($id);


            return response()->json($data);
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

    public function update(UpdateLeadRequest $request, $id)
    {
        DB::beginTransaction();



        $phone = $request->input('phone_number');

        if ($this->leadService->phoneNumberExistsInLeads($phone, $id)) {

            return response()->json([
                'success' => false,
                'message' => 'This Number already Exist',
            ], 500);
        }

        $data = $request->all(); // storing request data in array


        try {
            $lead = Lead::findOrFail($id);

            $data['updated_by'] = Auth::id();
            $lead->update($data);

            //check if lead has customer id then update the customer
            if ($lead->customer_id != null) {
                $this->updateOrCreateCustomer($lead);
            }

            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Lead Update successfully.',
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

    public function destroy($id)
    {


        DB::beginTransaction(); // Start a transaction

        try {
            $lead = Lead::find($id);

            $lead->delete(); // Delete the lead record

            DB::commit(); // Commit the transaction

            return response()->json([
                'success' => true,
                'message' => 'Lead Delete successfully.',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();  // Rollback the transaction if there is an error

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function applyBulkAction(Request $request)
    {
        $leadIds = $request->lead_ids;

        // Ensure agent_id is provided
        if ($request->agent_id != null) {
            // Update all leads using whereIn
            Lead::whereIn('id', $leadIds)->update([
                'agent_id' => $request->agent_id
            ]);
        }
        if ($request->source_id != null) {
            // Update all leads using whereIn
            Lead::whereIn('id', $leadIds)->update([
                'source_id' => $request->source_id
            ]);
        }
        if ($request->status_id != null) {
            // Update all leads using whereIn
            Lead::whereIn('id', $leadIds)->update([
                'status_id' => $request->status_id
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bulk Action performed successfully.',
        ], 200);
    }


    public function getLatestLeadRemarksReport(Request $request)
    {
        if ($request->lead_ids == null || count($request->lead_ids) == 0) {
            return back()->with('error', 'Please select at least one lead for the report.');
        }
        $leads = Lead::whereIn('id', $request->lead_ids)
            ->with(['activities' => function ($query) {
                $query->latest();
            }])
            ->get();

        $data = [];

        foreach ($leads as $lead) {
            $latestActivity = $lead->activities->first();

            $data[] = [
                'lead' => $lead->id,
                'full_name' => $lead->full_name,
                'company_name' => $lead->company_name,
                'email' => $lead->email,
                'phone_number' => $lead->phone_number,
                'lead_value' => $lead->lead_value,
                'last_comment' => $latestActivity ? $latestActivity->remarks : null,
                'last_comment_date' => $latestActivity ? $latestActivity->created_at->toDateString() : null,
            ];
        }

        return view('crm.reports.latest_lead_remarks', compact('data'));
    }

    /**
     * create boq if lead is colsed
     */
    public function closedLeadCreateBoq($lead_id)
    {
        //get the lead
        $lead = Lead::find($lead_id);
        //check status is the lead is closed , only closed lead boq can be created
        $isClosed = Status::isClosed($lead->status_id);
        if (!$isClosed) {
            return response()->json([
                'success' => false,
                'message' => "Lead is Not Qualified Yet",
            ], 500);
        }


        $validator = Validator::make($lead->toArray(), [
            'full_name' => 'required',
            'company_name' => 'required',
            'phone_number' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->all()
            ]);
        }


        $customer_id = $this->updateOrCreateCustomer($lead);


        $type = 'BOQ';
        $invoice_no = InvoiceMaster::generateInvoiceNo($type);
        $reference_no = InvoiceMaster::nextBoqReferenceNo(); // get next reference no for new boq

        $boq = InvoiceMaster::create([
            'date' => date('Y-m-d'),
            'type' => $type,
            'agent_id' => $lead->agent_id,
            'invoice_no' => $invoice_no,
            'reference_no' => $reference_no,
            'customer_id' => $customer_id,
            'lead_id' => $lead->id,
            'status' => 'pending',

        ]);

        return response()->json([
            'success' => true,
            'message' => 'BOQ added successfully.',
            'redirect_url' => route('boq.edit', $boq->id),
        ], 200);
    }

    public function updateOrCreateCustomer($lead)
    {
        $customer_id = $lead->customer_id;

        $data = [
            'type' => 'business',
            'party_type' => 'customer',
            'business_name' => $lead->company_name,
            'contact_person' => $lead->full_name,
            'email' => $lead->email,
            'mobile' => $lead->phone_number,
            'alternate_number' => $lead->other_phone_number,
        ];

        if ($customer_id == null) {
            $party = Party::create($data);
            $lead->update([
                'customer_id' => $party->id
            ]);

            $customer_id = $party->id;
        } else {

            $party = Party::find($customer_id);
            $party->update($data);
        }

        return $customer_id;
    }


    public function storeWebsiteLead(Request $request)
    {

        // Validate the request data
        $validator = Validator::make($request->all(), [
            'g-recaptcha-response' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->all()
            ]);
        }



        // Verify CAPTCHA with Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => "6Le9aiArAAAAAHKs4eYQQN5ud8fXxNIohTlQBwgD",
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        if (!($result['success'] ?? false)) {
            return response()->json([
                'success' => false,
                'message' => 'reCAPTCHA failed. Please try again.'
            ]);
        }

        $data = $request->all();

        DB::beginTransaction();

        try {

            Lead::create([
                'date' => date('Y-m-d'),
                'full_name' => $data['name'],
                'email' => $data['email'],
                'phone_number' => $data['phone'],
                'description' => 'Email Subject: ' . $data['subject'] . ' Messsage: ' . $data['message'],
                'source_id' => 3,
                'status_id' => 1,
                'priority_id' => 1,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lead Store successfully.',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
