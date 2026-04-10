<?php

namespace App\Models\Inventory;

use App\Models\Accounting\ChartOfAccount;
use App\Models\Startup\Tax;
use App\Models\Startup\Unit;

use App\Models\Startup\Brand;
use App\Models\Startup\Category;
use App\Models\Inventory\InvoiceDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_type_id',
        'model',
        'name',
        'description',
        'image',
        'link',
        'unit_id',
        'brand_id',
        'category_id',
        'tax_percentage',
        'is_active',
        'check_stock_qty',
        
        'revenue_coa_id',
        'purchase_coa_id',
        'cogs_coa_id',

        'created_by',
        'updated_by',
        'branch_id',
        'business_id',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function invoiceDetails(){
        return $this->hasMany(InvoiceDetail::class);
    }

    public function itemType(){
        return $this->belongsTo(ItemType::class);
    }

    public static function getRevenueAccounts()
    {
        return ChartOfAccount::where('type','revenue')->where('level',4)->get();
    }
    public static function getCogsAccounts()
    {
        return ChartOfAccount::where('type','expense')->where('level',4)->get();
    }
    public static function getPurchaseAccounts()
    {
        return ChartOfAccount::where('type','asset')->where('level',4)->get();
    }

}
