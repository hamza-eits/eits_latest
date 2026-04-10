<?php

namespace App\Http\Controllers\Crm;

use Carbon\Carbon;
use App\Models\Crm\FollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Startup\User;
use Yajra\DataTables\DataTables;

class FollowUpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::all();
        $leads = \App\Models\Crm\Lead::select('id', 'full_name')->get();

        try{
            if ($request->ajax()) {

                $query = FollowUp::with(['lead', 'user'])
                    ->orderBy('id', 'desc')
                    ->orderBy('date', 'desc');

                if ($request->user_id) {
                    $query->where('created_by', $request->user_id );
                }
    
                if ($request->start_date && $request->end_date) {
                    $query->whereBetween('date', [$request->start_date, $request->end_date]);
                }

                $data = $query->get();
    
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('party_name', function($row){
                        return $row->lead->full_name ?? 'N/A';
                    })
                    ->addColumn('user_name', function($row){
                        return $row->user->name ?? 'N/A';
                    })
                     ->addColumn('created_at', function($row){
                        return $row->created_at ? $row->created_at->format('Y-m-d') : 'N/A';
                    })
                    ->addColumn('notes', function($row){
                        return $row->notes ?? '-';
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
                                            <a href="javascript:void(0)" onclick="editFollowup(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
                                            </a>
                                        </li>
                                         <li>
                                            <a href="javascript:void(0)" onclick="deleteFollwup(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-trash font-size-16 text-danger me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>';
                        return $btn;
                    })
                    ->rawColumns(['action']) 
                    ->make(true);
            }
    
            return view('crm.follow_ups.index', compact('users', 'leads'));

        }catch (\Exception $e){
            return back()->with('flash-danger', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
           
            $data = [
                'lead_id' => $request->lead_id,
                'created_by' => Auth::id(),
                'date' => $request->date,
                'time' => $request->time,
                'notes' => $request->notes, 
                'remarks' => $request->remarks,
            ];
            
            FollowUp::create($data);
           
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Followup Added successfully.',
                'lead_id' => $request->lead_id,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit($id)
    {
        try {
            $data = FollowUp::findOrFail($id);
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            
            $followup = FollowUp::findOrFail($id);

            $data = [
                'updated_by' => Auth::id(),
                'date' => $request->date,
                'time' => $request->time,
                'notes' => $request->notes,
                'remarks' => $request->remarks,
            ];

            $followup->update($data); 
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data Update successfully.',
                ],200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $data = FollowUp::findOrFail($id);
            $lead_id = $data->lead_id;
            $data->delete();
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Follow Up Removed successfully.',
                'lead_id' => $lead_id,
                ],200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function renderList($lead_id)
    {
        $data = FollowUp::where('lead_id',$lead_id)->orderBy('created_at','desc')->get();
        return response()->json(view('crm.leads.render.follow_up_list', compact('data'))->render());
    } 

    public function notifications()
    {
        $userId = auth()->id();
        $followups = FollowUp::where('created_by', $userId)
            ->where('date', '>=', now()->toDateString()) 
            ->get(['id', 'date', 'time', 'remarks']);

        return response()->json($followups);
    }
}
