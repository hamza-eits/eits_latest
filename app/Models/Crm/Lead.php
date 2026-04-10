<?php

namespace App\Models\Crm;

use App\Models\Crm\Source;
use App\Models\Crm\Status;
use App\Models\Crm\Priority;
use App\Models\Startup\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory\InvoiceMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\LeadFactory; // ← Import your factory

class Lead extends Model
{
    use HasFactory;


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



    protected static function newFactory()
    {
        return LeadFactory::new();
    }


    protected $fillable = [
        'date',
        'customer_id',
        'full_name',
        'email',
        'position',
        'company_name',
        'website',
        'phone_number',
        'other_phone_number',
        
        'lead_value',
        
        'city',
        'state',
        'country',
        'address',
        'zip_code',
        'language',
        'description',
        
        'custom1',
        'custom2',
        'custom3',
        'custom4',
        
        'type',
        'agent_id',
        'source_id',
        'status_id',
        'qualified_status_id',
        'priority_id',
        'service_id',
        
        'campaign_id',
        'ad_id',
        'form_id',
        'leadgen_id',
        'created_time',
        'page_id',
        'adgroup_id',
        
        'created_by',
        'updated_by',
        
        'is_active',
    ];

    public function getPhoneNumberAttribute($value)
    {
        return  preg_replace('/[^\d+]/', '', trim($value));
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    public function status()
    {
        return $this->belongsTo(Status::class);
    }
    public function source()
    {
        return $this->belongsTo(Source::class);
    }
    public function priority()
    {
        return $this->belongsTo(Priority::class);
    }

    public function activities()
    {
        return $this->hasMany(LeadActivity::class);
    }

    public function boqs()
    {
        return $this->hasMany(InvoiceMaster::class);
    }


    
}
