<?php

namespace App\Http\Controllers\Crm;

use Illuminate\Http\Request;
use App\Models\Crm\CustomerTerms;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class CustomerTermsController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        

        try{
            if ($request->ajax()) {
                $data = CustomerTerms::all();
    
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
                                            <a href="'.route('customer-terms.edit', $row->id).'" onclick="editBrand(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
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
                    
                   
    
                    ->rawColumns(['action','image']) // Mark these columns as raw HTML
                    ->make(true);
            }
    
            return view('crm.customer_terms.index');

        }catch (\Exception $e){

            return back()->with('flash-danger', $e->getMessage());
        }
        
        
    }


    public function create()
    {
        return view('crm.customer_terms.create');
    }

    public function store(Request $request)
    {
        // Start a transaction
        DB::beginTransaction();

        try {

            

            $data = $request->all();// storing request data in array
         

            CustomerTerms::create($data);

            DB::commit();// Commit the transaction

            // Return a JSON response with a success message
          return to_route('customer-terms.index');
        

            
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
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        try {
            $data = CustomerTerms::findOrFail($id);

            return view('crm.customer_terms.edit', compact('data'));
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
        DB::beginTransaction();

        $data = $request->all();// storing request data in array
      

       try {
           $customerTerms = CustomerTerms::findOrFail($id);


           $customerTerms->update($data);

           DB::commit();// Commit the transaction

           return to_route('customer-terms.index');

           // Return a JSON response with a success message
          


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


        DB::beginTransaction();// Start a transaction

        try {
            $data = CustomerTerms::find($id);

            $data->delete();// Delete the brand record

            DB::commit();// Commit the transaction
            
            return response()->json([
                'success' => true,
                'message' => 'CustomerTerms Delete successfully.',
                ],200);
                
        } catch (\Exception $e) {
          
            DB::rollBack();  // Rollback the transaction if there is an error

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
        
    }
    public function fetchRecord($id)
    {
        $description = '';

        if ($id != 0) {
            $customerTerms = CustomerTerms::find($id);
            $description = $customerTerms->description ?? '';
        }

        return response()->json([
            'success' => true,
            'data' => $description,
        ], 200);
    }


   


}
