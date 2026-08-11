<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeploymentTarget extends Model
{
    use HasFactory;

    protected $fillable = ['deployment_id','target_type','target_id','status','last_message'];

    public function deployment()
    {
        return $this->belongsTo(Deployment::class);
    }

    public function statuses()
    {
        return $this->hasMany(DeploymentStatus::class);
    }
}
