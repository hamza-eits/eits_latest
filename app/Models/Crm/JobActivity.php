<?php

namespace App\Models\Crm;

use App\Models\Startup\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'date_time',
        'remarks',
        'created_by',
        'updated_by',
        'media',
    ];

    protected $casts = [
        'media' => 'array',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
