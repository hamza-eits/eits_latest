<?php

namespace App\Http\Controllers\Inventory;

use App\Models\Startup\Tax;
use App\Models\Startup\Unit;

use Illuminate\Http\Request;
use App\Models\Startup\Brand;
use App\Models\Inventory\Item;
use App\Models\Startup\Category;
use Yajra\DataTables\DataTables;
use App\Models\Inventory\ItemType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Accounting\ChartOfAccount;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        
        $categories = Category::all();
        $brands = Brand::all();
        $taxes = Tax::all();
        $units = Unit::all();
        $itemTypes = ItemType::all();
        $revenueAccounts = Item::getRevenueAccounts();
        $purchaseAccounts = Item::getPurchaseAccounts();
        $cogsAccounts = Item::getCogsAccounts();

        try{
            if ($request->ajax()) {
                $data = Item::all();

    
                return Datatables::of($data)
                    ->addIndexColumn()
                    // Status toggle column
                    ->addColumn('category', function ($row) {
                        return $row->category->name ?? 'N/A';
                    })
                    ->addColumn('item_type', fn($row) => $row->itemType->name  ?? 'N/A')
                   
                    ->addColumn('unit', function ($row) {
                        return ($row->unit_id) ? $row->unit->base_unit.' , '.$row->unit->child_unit : '-';
                        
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
                                            <a href="javascript:void(0)" onclick="editItem(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
                                            </a>
                                        </li>
                                         <li>
                                            <a href="javascript:void(0)" onclick="deleteItem(' . $row->id . ')" class="dropdown-item">
                                                <i class="bx bx-trash font-size-16 text-danger me-1"></i> Delete
                                            </a>
                                        </li>
                                       
                                       
                                    </ul>
                                </div>
                            </div>';
    
                   
                    return $btn;
                   
                    })
                    
                    ->addColumn('image', function ($row) {
                        $imageUrl = $row->image 
                            ? asset('/build/img/items/' . $row->image) 
                            : asset('/build/img/default.png');
                    
                        return '
                            <a href="javascript:void(0);" class="item-img stock-img">
                                <img src="' . $imageUrl . '" alt="'.$row->image .'"  width="50px" height="50px" >
                            </a>';
                    })

    
                    ->rawColumns(['action','image']) // Mark these columns as raw HTML
                    ->make(true);
            }
    
            return view('inventory.items.index', 
            compact('categories','brands','taxes','units','itemTypes','revenueAccounts','purchaseAccounts','cogsAccounts'));


        }catch (\Exception $e){

            return back()->with('flash-danger', $e->getMessage());
        }
        
        
    }

    public function store(Request $request)
    {
       
        // Start a transaction
        DB::beginTransaction();

        try {

            $validator = Validator::make($request->all(), [
                'item_type_id' => 'required', 
                'revenue_coa_id' => 'required', 
                'model' => 'nullable|string|max:255', 
                'name' => 'required|string|max:100', 
                'description' => 'nullable|string|max:1000', 
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
                'link' => 'nullable|url|max:255', 
                'unit_id' => 'nullable|integer', 
                'brand_id' => 'nullable|integer', 
                'category_id' => 'nullable|integer', 
                'tax_percentage' => 'nullable|numeric|min:0|max:100', 
                'is_active' => 'boolean',
                'check_stock_qty' => 'required|boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }

            $data = $request->all();// storing request data in array

             // Handle the image upload
            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                $request->image->move(public_path('build/img/items'), $imageName);
                $data['image'] = $imageName; // Save the image name in the data array
            }

            Item::create($data);

            DB::commit();// Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => 'Item added successfully.',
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
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        try {
            $data = Item::findOrFail($id);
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

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'item_type_id' => 'required',                 
            'revenue_coa_id' => 'required', 
            'model' => 'nullable|string|max:255', 
            'name' => 'required|string|max:100', 
            'description' => 'nullable|string|max:1000', 
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
            'link' => 'nullable|url|max:255', 
            'unit_id' => 'nullable|integer', 
            'brand_id' => 'nullable|integer', 
            'category_id' => 'nullable|integer', 
            'tax_percentage' => 'nullable|numeric|min:0|max:100', 
            'is_active' => 'boolean',
            'check_stock_qty' => 'required|boolean'

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

       
        $data = $request->all();// storing request data in array
      

       try {
           $item = Item::findOrFail($id);

           // Handle the image upload
           if ($request->hasFile('image')) {
               // Delete old image if it exists
               if ($item->image) {
                    $imagePath = public_path('build/img/items/' . $item->image);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

               $imageName = time() . '.' . $request->image->extension();
               $request->image->move(public_path('build/img/items'), $imageName);
               $data['image'] = $imageName; // Save the image name in the data array
           }


           $item->update($data);

           DB::commit();// Commit the transaction

           // Return a JSON response with a success message
           return response()->json([
               'success' => true,
               'message' => 'Item Update successfully.',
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

    /**
     * Remove the specified resource from storage.
     */
   
    public function destroy($id)
    {


        DB::beginTransaction();// Start a transaction

        try {
            $item = Item::find($id);

            if ($item->image) {
                $imagePath = public_path('build/img/items/' . $item->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }


            $item->delete();// Delete the item record

            DB::commit();// Commit the transaction
            
            return response()->json([
                'success' => true,
                'message' => 'Item Delete successfully.',
                ],200);
                
        } catch (\Exception $e) {
          
            DB::rollBack();  // Rollback the transaction if there is an error

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
        
    }


    // public function fetchItemSelectOptions(Request $request)
    // {
    //     $search = $request->input('q');
    //     $results = Item::where('item_type_id',1)
    //     ->when($search, function ($query, $search) {
    //         return $query->where('name', 'like', '%' . $search . '%');  // Replace 'name' with the relevant column
    //     })
    //     ->limit(10)  // Optional: Limit the results (you can adjust this based on needs)
    //     ->get();
    //     return response()->json([
    //         'items' => $results->map(function ($item) {
    //             return [
    //                 'id' => $item->id,  // The ID of the item
    //                 'text' => $item->name,  // The text to display in the dropdown
    //             ];
    //         })
    //     ]);
    // }
    public function fetchItemSelectOptions(Request $request)
    {
        $search = $request->input('q');

        $results = Item::query()
            ->where('item_type_id', 1)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('name', 'like', '%' . $search . '%')
                        ->orWhere('model', 'like', '%' . $search . '%');
                });
            })
            ->limit(10)
            ->get();

        return response()->json([
            'items' => $results->map(function ($item) {
                $label = trim(($item->model ? $item->model . ' - ' : '') . $item->name);

                return [
                    'id' => $item->id,
                    'text' => $label,
                ];
            })
        ]);
    }



    public function fetchItemImage($id)
    {
        
        $item = Item::find($id);

        $imageWithPath = asset('build/img/items/' . $item->image);

        return response()->json([
            'image_wih_path' => $imageWithPath,
        ]);
    }
    public function updateItemImage(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $item = Item::find($request->item_id);

        // Delete old image if exists
        if ($item->image) {
            $oldImagePath = public_path('build/img/items/' . $item->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        // Save new image
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('build/img/items'), $imageName);

        // Update DB
        $item->image = $imageName;
        $item->save();

        return response()->json([
            'success' => true,
            'message' => 'Image updated successfully.',
            'image_with_path' => asset('build/img/items/' . $imageName),
        ]);
    }






   


}
/*
 public function fetchItemImage($id)
    {
        
        $item = Item::find($id);

        if (!$item) {
            return response()->json(['error' => 'Item not found.']);
        }

        if (!$item->image) {
            return response()->json(['error' => 'Item has no image.']);
        }

        $imagePath = public_path('build/img/items/' . $item->image);

        if (!file_exists($imagePath)) {
            return response()->json(['error' => 'Image file does not exist.']);
        }

        $imageWithPath = asset('build/img/items/' . $item->image);

        return response()->json([
            'image_wih_path' => $imageWithPath,
        ]);
    }
*/