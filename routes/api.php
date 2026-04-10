<?php

use App\Http\Controllers\Crm\LeadController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MetaWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/webhook/meta', [MetaWebhookController::class, 'handle']);
Route::get('/webhook/meta', [MetaWebhookController::class, 'test']);

Route::get('store-website-lead', [LeadController::class, 'storeWebsiteLead']);