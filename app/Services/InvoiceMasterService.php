<?php

namespace App\Services;

use Exception;

use App\Models\Crm\Job;
use App\Models\Accounting\Voucher;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\InvoiceMaster;

class InvoiceMasterService
{
     /**
     * update status of table invoice_master
     * @param int invoice master id
     * @param string pending,completed
     */
    public function updateStatus($id,$status)
    {
        $record = InvoiceMaster::find($id);
        $record->update([
            'status' => $status
        ]);
    }

    /**
     * update is_lock value of table invoice_master
     * @param int invoice master id
     * @param int 0 or 1
     */
    public function updateIsLocked($id,$value)
    {
        $record = InvoiceMaster::find($id);
        $record->update([
            'is_locked' => $value
        ]);
    }

    public function updateIsPosted($id,$value)
    {
        $record = InvoiceMaster::find($id);
        $record->update([
            'is_posted' => $value
        ]);
    }
    public function updateIsKnockedOff($id,$value)
    {
        $record = InvoiceMaster::find($id);
        $record->update([
            'is_knocked_off' => $value
        ]);
    }

    public function knockOffInvoice($invoice_master_type_boq_id)
    {
       
        $this->updateStatus($invoice_master_type_boq_id,'knocked_off');
        $this->updateIsLocked($invoice_master_type_boq_id,1);
        $this->updateIsKnockedOff($invoice_master_type_boq_id,1);

    }

    public function createJob($saleInvoice)
    {
        $job_no = Job::generateJobNo();
        Job::create([
            'job_no' => $job_no,
            'start_date' => date('Y-m-d'),
            'customer_id' => $saleInvoice->customer_id,
            'boq_id' => $saleInvoice->invoice_master_type_boq_id,
            'sale_invoice_id' => $saleInvoice->id,
            'job_status_id' => 1
        ]);
    }


   
     
}