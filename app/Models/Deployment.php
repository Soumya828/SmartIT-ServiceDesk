<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deployment extends Model
{
    use HasFactory;

    protected $fillable = ['software_package_id','policy_id','status','scheduled_at','started_at','completed_at','notes','created_by'];

    public function package()
    {
        return $this->belongsTo(SoftwarePackage::class, 'software_package_id');
    }

    public function policy()
    {
        return $this->belongsTo(DeploymentPolicy::class, 'policy_id');
    }

    public function targets()
    {
        return $this->hasMany(DeploymentTarget::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
