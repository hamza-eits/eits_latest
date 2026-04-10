<?php

namespace App\Models\Accounting;

use App\Models\Startup\Party;
use App\Models\Accounting\Journal;
use Illuminate\Database\Eloquent\Model;
use App\Models\Accounting\ExpenseDetail;
use App\Models\Accounting\ChartOfAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'expense_no',
        'party_id',
        'chart_of_account_id',
        'description',
        'total_amount',
        'total_tax_amount',
        'grand_total',
        'attachment',
        'created_by',
        'updated_by',
        'branch_id',
        'business_id',
        'tax_filing_id',
        'is_tax_filed',
    ];

    public function details(){
        return $this->hasMany(ExpenseDetail::class);
    }
    public function journals(){
        return $this->hasMany(Journal::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
    
    public function party()
    {
        return $this->belongsTo(Party::class);
    }
    public function supplier()
    {
        return $this->belongsTo(Party::class)->where('party_type','supplier');
    }
    
}
