<?php

use App\Http\Controllers\Accounts;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboard;
use App\Http\Controllers\AgentDashboard;
use App\Http\Controllers\TestController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\LegacyController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\SalemanDashboard;
use App\Http\Controllers\ArtisanController;


use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\AdminLeadDashboard;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\RawQueryController;
use App\Http\Controllers\MetaWebhookController;
use App\Http\Controllers\RoleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('legacy', LegacyController::class);

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/artisan', ArtisanController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified',])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/refresh-session', [SessionController::class, 'refreshSession']);
    Route::post('/logout', [SessionController::class, 'logout']);

   
    
    Route::get('/admin-dashboard', AdminDashboard::class)->name('admin-dashboard');
    Route::get('/agent-dashboard', AgentDashboard::class)->name('agent-dashboard');
    Route::get('/admin-lead-dashboard', AdminLeadDashboard::class)->name('admin-lead-dashboard');
    Route::get('/saleman-dashboard', SalemanDashboard::class)->name('saleman-dashboard');

    Route::resource('roles', RoleController::class);

    
   


});

Route::get('raw-query', RawQueryController::class);

Route::get('test',[TestController::class, 'test']);

Route::post('/webhook/meta', [MetaWebhookController::class, 'handle']);
Route::get('/webhook/meta', [MetaWebhookController::class, 'test']);
Route::get('/webhook/meta/manually-store-lead/{leadgen_id}', [MetaWebhookController::class, 'manuallyStoreLead']);

Route::get('/facebook', [FacebookController::class, 'getUser']);

Route::get('/welcome', [LandingController::class, 'landingpage']);



Route::redirect('URI', 'URI', 301);
require __DIR__.'/auth.php';
require __DIR__.'/accounting.php';
require __DIR__.'/startup.php';
require __DIR__.'/crm.php';
require __DIR__.'/inventory.php';
require __DIR__.'/artisan.php';
