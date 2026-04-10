<?php

namespace App\Models\Crm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'customer_id',
        'date',
        'time',
        'notes',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    } 

    public function user()
    {
        return $this->belongsTo(\App\Models\Startup\User::class, 'created_by');
    }
}
