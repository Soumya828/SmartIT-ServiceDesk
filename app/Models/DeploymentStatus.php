<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeploymentStatus extends Model
{
    use HasFactory;

    protected $fillable = ['deployment_target_id','status','message','reported_at'];

    public function target()
    {
        return $this->belongsTo(DeploymentTarget::class, 'deployment_target_id');
    }
}
