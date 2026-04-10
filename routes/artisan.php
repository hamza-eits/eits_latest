<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/php-artisan-optimize-clear', function () {
    // Clear caches
    Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Commands executed successfully optimize:clear',
        'output' => Artisan::output(),
    ]);
});
Route::get('/php-artisan-migrate', function () {
    
    // Run migrations
    Artisan::call('migrate', [
        '--force' => true, // required to run in production
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Commands executed successfully migrate',
        'output' => Artisan::output(),
    ]);
});
