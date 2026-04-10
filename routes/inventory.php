<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Inventory\BoqController;
use App\Http\Controllers\Inventory\ItemController;
use App\Http\Controllers\Inventory\ReportsController;
use App\Http\Controllers\Inventory\QuotationController;
use App\Http\Controllers\Inventory\SaleInvoiceController;
use App\Http\Controllers\Inventory\PurchaseOrderController;
use App\Http\Controllers\Inventory\PurchaseInvoiceController;
use App\Http\Controllers\Inventory\SaleInvoiceReceiptController;
use App\Http\Controllers\Inventory\MaterialRequisitionController;
use App\Http\Controllers\Inventory\PurchaseInvoiceReturnController;

Route::middleware(['auth'])->group(function () {

    Route::resource('material-requisition', MaterialRequisitionController::class);

    Route::resource('purchase-order', PurchaseOrderController::class);

    Route::post('boq/replicate-record/{id}', [BoqController::class, 'replicateRecord'])->name('boq.replicateRecord');
    Route::post('boq/revise-record/{id}', [BoqController::class, 'reviseRecord'])->name('boq.reviseRecord');
    Route::get('boq/{boqId}/sale-invoice/create', [BoqController::class, 'createSaleInvoice'])->name('boq.createSaleInvoice');
    Route::post('boq/sale-invoice/store', [BoqController::class, 'storeSaleInvoice'])->name('boq.storeSaleInvoice');
    Route::get('boq/{boq_id}/pdf/{download?}', [BoqController::class, 'pdf'])->name('boq.pdf');
    Route::get('boqs/pending', [BoqController::class, 'pendingIndex'])->name('boq.pending.index');

    Route::resource('boq', BoqController::class);

    Route::get('fetchItemSelectOptions', [ItemController::class, 'fetchItemSelectOptions'])->name('fetchItemSelectOptions');
    Route::get('fetchItemImage/{id}', [ItemController::class, 'fetchItemImage'])->name('fetchItemImage');
    Route::post('/items/update-image', [ItemController::class, 'updateItemImage'])->name('updateItemImage');

    Route::resource('item', ItemController::class);

    Route::post('purchase-invoice/posting/{id}', [PurchaseInvoiceController::class, 'posting'])->name('purchase-invoice.posting');
    Route::resource('purchase-invoice', PurchaseInvoiceController::class);

    Route::post('purchase-invoice-return/posting/{id}', [PurchaseInvoiceReturnController::class, 'posting'])->name('purchase-invoice-return.posting');
    Route::resource('purchase-invoice-return', PurchaseInvoiceReturnController::class);

    Route::resource('quotation', QuotationController::class);
    Route::get('quotation/{quotation_id}/pdf/{download?}', [QuotationController::class, 'pdf'])->name('quotation.pdf');

    Route::post('sale-invoice/posting/{id}', [SaleInvoiceController::class, 'posting'])->name('sale-invoice.posting');
    Route::resource('sale-invoice', SaleInvoiceController::class);

    Route::resource('sale-invoice-receipt', SaleInvoiceReceiptController::class);

    Route::get('reports/item-inventory-request', [ReportsController::class, 'itemInventoryRequest'])
        ->name('reports.item-inventory-request');
    Route::post('reports/item-inventory-show', [ReportsController::class, 'itemInventoryShow'])
        ->name('reports.item-inventory-show');
});
