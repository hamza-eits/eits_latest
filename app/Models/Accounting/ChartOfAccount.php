<?php

namespace App\Models\Accounting;

use App\Models\Accounting\Journal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChartOfAccount extends Model
{
    use HasFactory;
    public $incrementing = false;
    protected $fillable = [

        'id',
        'name',
        'description',
        'level',
        'parent_id',
        'type',
        'category',
        'is_lock',
        'is_active',
        'created_by',
        'updated_by',
        'branch_id',
        'business_id',
    ];

    // Define a relationship for the parent account
    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    // Define a relationship for child accounts
    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    public function journels()
    {
        return $this->hasMany(Journal::class);
    }

    public function scopeLevelFourAccounts($query)
    {
        return $query->select('id','name','level')->where('level',4)->get();
    }


    
}
