<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RawQueryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return response()->json([
            'message' => 'This is a raw query controller',
        ]);
        $query = "ALTER TABLE `leads` ADD `customer_id` BIGINT(20) NULL AFTER `date`";
        
        try {
            // Execute the raw query
            $result = DB::statement($query);

            // Return the result as a JSON response
            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            // Handle any errors that occur during query execution
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}