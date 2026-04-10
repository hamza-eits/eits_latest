<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ArtisanController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // dd('ArtisanController');
        
        
        
        // Specify the Artisan commands you want to run
        $commands = [
            // 'make:model Crm/CustomerTerm',
            'make:controller Accounting/PnlController -r',
            // 'make:seeder Inventory/jobSeeder',
            // 'make:migration create_customer_terms_table',
        ];

        $output = '';
        foreach ($commands as $command) {
            // Run each command
            Artisan::call($command);
            $output .= Artisan::output() . '<br>';
        }
        
        // Return the output of the commands
        return response($output);
    }
}
