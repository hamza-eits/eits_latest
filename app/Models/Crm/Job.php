<?php

namespace App\Models\Crm;

use App\Models\Crm\JobStatus;
use App\Models\Startup\Party;
use App\Models\Crm\JobExpense;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\InvoiceMaster;
use App\Models\Startup\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
  use HasFactory;

  protected $fillable = [
    'job_no',
    'name',
    'start_date',
    'end_date',
    'no_of_days',
    'description',

    'customer_id',
    'boq_id',
    'sale_invoice_id',
    'job_status_id',
    'editor_id',

    'is_locked',
    'is_posted',

    'created_by',
    'updated_by',
    'branch_id',
    'business_id',
  ];

  public function customer()
  {
    return $this->belongsTo(Party::class, 'customer_id');
  }

  public function jobStatus()
  {
    return $this->belongsTo(JobStatus::class);
  }

  public function jobMembers()
  {
    return $this->hasMany(JobMember::class);
  }
  public function jobExpenses()
  {
    return $this->hasMany(JobExpense::class);
  }

  public function jobActivities()
  {
    return $this->hasMany(JobActivity::class);
  }

  public function boq()
  {
    return $this->belongsTo(InvoiceMaster::class, 'boq_id');
  }
  public function saleInvoice()
  {
    return $this->belongsTo(InvoiceMaster::class, 'sale_invoice_id');
  }

  // $newInvoiceNo = InvoiceMaster::generateInvoiceNo('PRO','production');
  public static function generateJobNo()
  {
    $prefix = 'JOB';
    // Fetch the maximum numeric part of the number, increment it by 1
    // SUBSTRING_INDEX extracts the numeric part after the last '-'
    // CAST converts it to an integer for comparison
    $max_job_no = DB::table('jobs')
      ->select(DB::raw("MAX(CAST(SUBSTRING_INDEX(job_no, '-', -1) AS UNSIGNED) + 1) as maximum"))
      ->value('maximum');

    // Check if there is an existing invoice number
    if ($max_job_no != null) {
      // If a maximum exists, create the new invoice number by appending the incremented value to the prefix
      $new_job_no = $prefix . '-' . $max_job_no;
      return $new_job_no;
    } else {
      // If no existing invoice, create the first invoice number with the prefix and start from '1'
      $new_job_no = $prefix . '-' . '1';
      return $new_job_no;
    }
  }
}
