<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchDeploymentTarget extends Model
{
    use HasFactory;

    protected $fillable = ['patch_deployment_id','device_id','status','last_message'];

    public function deployment()
    {
        return $this->belongsTo(PatchDeployment::class, 'patch_deployment_id');
    }
}
