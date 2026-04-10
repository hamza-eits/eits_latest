<?php

namespace App\Models\Crm;

use App\Models\Accounting\ChartOfAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobExpense extends Model
{
    use HasFactory;
    public $fillable = [
        'job_id',
        'chart_of_account_id',
        'narration',
        'amount',
    ];

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

}
