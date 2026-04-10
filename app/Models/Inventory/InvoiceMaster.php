<?php

namespace App\Models\Inventory;

use Carbon\Carbon;
use App\Models\Crm\Lead;
use App\Models\Startup\Party;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory\InvoiceDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoiceMaster extends Model
{
    use HasFactory;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('list-by-user-type', function (Builder $builder) {

            $user = Auth::user();

            // Apply scope only when user is logged in
            if ($user && !$user->hasRole(['admin'])) {
                $builder->where('agent_id', $user->id);
            }
        });
    }

    protected $fillable = [
        'date',
        'due_date',
        'type',
        'invoice_no',
        'reference_no',
        'version_no',
        'supplier_id',
        'customer_id',
        'saleman_id',
        'agent_id',
        'total_quantity',
        'total_gross_amount',
        'total_net_amount',
        'item_total_amount',
        'total_project_cost',

        'total_margin_percentage',
        'total_margin_amount',

        'total_margin_after_vender_vat', //it has no relation, it is added becuase of client req
        'total_margin_percentage_after_vender_vat', //it has no relation, it is added becuase of client req

        'discount_type',
        'discount_value',
        'total_discount_amount',
        'total_after_discount',
        'tax_type',
        'tax_value',
        'total_tax_amount',
        'grand_total',
        'total_material_cost',
        'labour_cost',
        'transport_cost',
        'material_delivery_cost',
        'status',
        'lead_id',

        'reference_boq_id',
        'reference_sale_invoice_id',


        'tax_filing_id',
        'is_tax_filed',
        'is_locked',
        'is_posted',
        'is_knocked_off',
        'is_revised',
        'created_by',
        'updated_by',
        'branch_id',
        'business_id',
        'description',
        'location',
        'state',
        'country',
        'customer_terms',
    ];

    protected function formattedDate(): Attribute
    {
        return Attribute::make(
            get: fn() => date('d-m-Y', strtotime($this->date))
        );
    }
    protected function formattedDueDate(): Attribute
    {
        return Attribute::make(
            get: fn() => date('d-m-Y', strtotime($this->due_date))
        );
    }

    protected function formattedLocation(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->location . ', ' . $this->state
        );
    }

    public function supplier()
    {
        return $this->belongsTo(Party::class, 'supplier_id');
    }
    public function customer()
    {
        return $this->belongsTo(Party::class, 'customer_id');
    }
    public function saleman()
    {
        return $this->belongsTo(User::class, 'saleman_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function details()
    {
        return $this->hasMany(InvoiceDetail::class);
    }
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    // 🔁 BOQ this invoice refers to (parent)
    public function referenceBoq()
    {
        return $this->belongsTo(InvoiceMaster::class, 'reference_boq_id');
    }

    // 🔁 Sale invoice this invoice refers to (parent)
    public function referenceSaleInvoice()
    {
        return $this->belongsTo(InvoiceMaster::class, 'reference_sale_invoice_id');
    }




    // $newInvoiceNo = InvoiceMaster::generateInvoiceNo('PRO','production');
    public static function generateInvoiceNo($type)
    {
        // Fetch the maximum numeric part of the invoice_no, increment it by 1
        // SUBSTRING_INDEX extracts the numeric part after the last '-'
        // CAST converts it to an integer for comparison
        $max_invoice_no = DB::table('invoice_masters')
            ->select(DB::raw("MAX(CAST(SUBSTRING_INDEX(invoice_no, '-', -1) AS UNSIGNED) + 1) as maximum"))
            ->where('type', $type) // Filter by type (e.g., 'receipt')
            ->value('maximum');

        // Check if there is an existing invoice number
        if ($max_invoice_no != null) {
            // If a maximum exists, create the new invoice number by appending the incremented value to the prefix
            $new_invoice_no = $type . '-' . $max_invoice_no;
            return $new_invoice_no;
        } else {
            // If no existing invoice, create the first invoice number with the type and start from '1'
            $new_invoice_no = $type . '-' . '1';
            return $new_invoice_no;
        }
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');
    }

    /**
     * @param $supplier_id
     * @param $item_id
     * @param $quantity
     * @return float
     */

    public static function getMaxItemPurchaseBySupplier($supplier_id, $item_id, $quantity)
    {
        $maxPurchase = DB::table('invoice_masters as master')
            ->join('invoice_details as detail', 'master.id', '=', 'detail.invoice_master_id')
            ->where('master.supplier_id', $supplier_id)
            ->where('detail.item_id', $item_id)
            ->select(
                'master.id as invoice_master_id',
                'master.supplier_id as supplier_id',
                'master.invoice_no as invoice_no',
                'master.date as invoice_date',
                'detail.item_id as item_id',
                'detail.purchase_unit_price as purchase_unit_price',
                'detail.cost_unit_price as cost_unit_price',
                'detail.tax_rate as tax_rate'
            )
            ->orderBy('detail.cost_unit_price', 'desc')
            ->first();

        $gossAmount = $maxPurchase->purchase_unit_price * $quantity;
        $taxAmount = ($maxPurchase->purchase_unit_price * $maxPurchase->tax_rate / 100) * $quantity;

        $data = [
            'item_id' => $item_id,
            'quantity' => $quantity,
            'purchase_unit_price' => $maxPurchase->purchase_unit_price,
            'cost_unit_price' => $maxPurchase->cost_unit_price,
            'gross_amount' => $gossAmount,
            'net_amount' => $gossAmount,
            'tax_type' => 'exclusive',
            'tax_rate' => $maxPurchase->tax_rate,
            'tax_amount' => $taxAmount,
            'total' => $gossAmount + $taxAmount
        ];


        return $data;
    }

    public static function nextBoqReferenceNo()
    {
        // Fetch only 'invoice_no' of the latest BOQ invoice with invoice_no like "BOQ-%"
        $lastInvoiceNo = DB::table('invoice_masters')
            ->where('type', 'BOQ')
            ->where('invoice_no', 'like', 'BOQ-%')
            ->latest('id')
            ->value('invoice_no'); // directly get the invoice_no of the latest record

        // Extract the number part from the invoice_no
        $lastNumber = 0;
        if ($lastInvoiceNo && preg_match('/BOQ-(\d+)/', $lastInvoiceNo, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        // Next number
        $nextNumber = $lastNumber + 1;

        // mask the number upto 5 digits from left
        $maskedNextNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        // Use today's date and version 0 (or adjust as needed)
        $year = now()->format('y');
        $version = 0;

        // Return the next new reference_no
        return 'R' . $version . ' - ' . $year . ' - ' . $maskedNextNumber;
    }

    // // Custom accessor for boqReferenceNo
    // protected function boqReferenceNo(): Attribute
    // {
    //     return Attribute::make(
    //         get: function () {
    //             // Get last two digits of year
    //             $year = $this->date ? Carbon::parse($this->date)->format('y') : today()->format('y');

    //             // Extract number from type (like "BOQ-3")
    //             $typeNumber = null;
    //             if ($this->type && preg_match('/BOQ-(\d+)/', $this->invoice_no, $matches)) {
    //                 $typeNumber = $matches[1];
    //             } else {
    //                 $typeNumber = 0;
    //             }

    //             $typeNumber = str_pad($typeNumber, 5, '0', STR_PAD_LEFT);

    //             // Combine everything
    //             return 'R' . $this->version_no . ' - ' . $year . ' - ' . $typeNumber;
    //         }
    //     );
    // }
}
