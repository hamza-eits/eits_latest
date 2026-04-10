<?php

namespace App\Models\Crm;

use App\Models\Crm\JobRole;
use App\Models\Startup\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobMember extends Model
{
    use HasFactory;

    public $fillable = [
        'job_id',
        'member_id',
        'job_role_id',
    ];

    public function jobMember()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function jobRole()
    {
        return $this->belongsTo(JobRole::class);
    }
}
