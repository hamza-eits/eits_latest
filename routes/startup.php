<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Startup\TaxController;
use App\Http\Controllers\Startup\UnitController;
use App\Http\Controllers\Startup\UserController;
use App\Http\Controllers\Startup\BrandController;
use App\Http\Controllers\Startup\PartyController;
use App\Http\Controllers\Startup\CompanyController;
use App\Http\Controllers\Startup\CategoryController;
use App\Http\Controllers\Startup\WarehouseController;
use App\Http\Controllers\Startup\ServiceTypeController;
use App\Http\Controllers\Startup\PartyWarehouseController;
use App\Http\Controllers\Startup\RolePermissionsController;

Route::middleware(['auth'])->group(function () {

    Route::resource('brand', BrandController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('tax', TaxController::class);
    Route::resource('warehouse', WarehouseController::class);
    Route::resource('unit', UnitController::class);

    Route::get('role-permissions/ajax', [RolePermissionsController::class, 'ajax'])->name('role-permissions.ajax');
    Route::resource('role-permissions', RolePermissionsController::class);



    Route::get('user/download-sample-file', [UserController::class, 'downloadSampleFile'])->name('user.downloadSampleFile');
    Route::post('user/upload-file', [UserController::class, 'uploadFile'])->name('user.uploadFile');
    Route::resource('user', UserController::class);
    Route::resource('service-type', ServiceTypeController::class);



    Route::get('party-index/{type?}', [PartyController::class, 'index'])->name('party-index');
    Route::resource('party', PartyController::class);

    Route::get('party-warehouse/fetch-list/{party_id}', [PartyWarehouseController::class, 'fetchList'])->name('party-warehouse.fetchList');
    Route::resource('party-warehouse', PartyWarehouseController::class);

    Route::resource('company-info', CompanyController::class);
});
