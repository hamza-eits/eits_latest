<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Crm\JobController;
use App\Http\Controllers\Crm\LeadController;
use App\Http\Controllers\ProfitLossController;
use App\Http\Controllers\BalanceSheetController;
use App\Http\Controllers\Crm\CampaignController;
use App\Http\Controllers\Crm\FollowUpController;
use App\Http\Controllers\ItemWiseSaleController;
use App\Http\Controllers\Crm\JobMemberController;
use App\Http\Controllers\Crm\JobExpenseController;
use App\Http\Controllers\Crm\LeadReportController;
use App\Http\Controllers\Crm\JobActivityController;
use App\Http\Controllers\Crm\LeadActivityController;
use App\Http\Controllers\Crm\CustomerTermsController;
use App\Http\Controllers\Crm\CalendarController;

Route::middleware(['auth'])->group(function () {


    Route::post('latest-lead-remarks-report', [LeadController::class, 'getLatestLeadRemarksReport'])
        ->name('getLatestLeadRemarksReport');


    Route::get('closed-lead-create-boq/{id}', [LeadController::class, 'closedLeadCreateBoq'])->name('lead.closedLeadCreateBoq');
    Route::post('closed-lead-create-boq/{id}', [LeadController::class, 'closedLeadCreateBoq'])->name('lead.closedLeadCreateBoq');
    Route::post('lead/apply-bulk-action', [LeadController::class, 'applyBulkAction'])->name('lead.apply-bulk-action');
    Route::resource('lead', LeadController::class);

    Route::resource('campaign', CampaignController::class);

    Route::get('lead-activity/render-list/{lead_id}', [LeadActivityController::class, 'renderList'])->name('lead-activity.render-list');
    Route::resource('lead-activity', LeadActivityController::class);

    Route::get('follow-up/render-list/{lead_id}', [FollowUpController::class, 'renderList'])->name('follow-up.render-list');
    Route::get('/followup/notifications', [FollowUpController::class, 'notifications'])->name('followup.notifications');
    
    Route::get('/ajax_followup', [CalendarController::class, 'ajax_followup'])->name('ajax_followup');
    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/followup/update/{id}', [CalendarController::class, 'update'])->name('followup.update');

    Route::resource('follow-up', FollowUpController::class);

    Route::post('job/posting', [JobController::class, 'posting'])->name('job-posting');
    Route::resource('job', JobController::class);
    Route::resource('job-member', JobMemberController::class);
    Route::resource('job-expense', JobExpenseController::class);
    Route::resource('job-activity', JobActivityController::class);
    Route::post('job-activity/delete-attachment/{id}', [JobActivityController::class, 'deleteAttachment'])->name('job-activity.deleteAttachment');


    Route::get('lead-report/request', [LeadReportController::class, 'request'])->name('lead-report.request');
    Route::post('lead-report/show', [LeadReportController::class, 'show'])->name('lead-report.show');

    Route::get('customer-terms/fetch-record/{id}', [CustomerTermsController::class, 'fetchRecord'])->name('customer-terms.fetch-record');
    Route::resource('customer-terms', CustomerTermsController::class);

    Route::prefix('comparison-reports')->name('comparison-reports.')->group(function(){
	Route::get('profit-loss', [ProfitLossController::class, 'show'])->name('profit-loss');	
	Route::get('item-wise-sales', [ItemWiseSaleController::class, 'show'])->name('item-wise-sales');	
	Route::get('balance-sheet', [BalanceSheetController::class, 'show'])->name('balance-sheet');	

});
});
