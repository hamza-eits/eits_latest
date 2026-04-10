<?php

namespace App\Models\Startup;

use App\Models\Inventory\InvoiceDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'created_by',
        'updated_by',
        'branch_id',
        'business_id',
    ];


    public function invoiceDetails()
    {
        return $this->hasMany(InvoiceDetail::class);
    }

}
