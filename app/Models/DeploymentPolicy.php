<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeploymentPolicy extends Model
{
    use HasFactory;

    protected $fillable = ['name','rules','require_approval'];

    public function deployments()
    {
        return $this->hasMany(Deployment::class, 'policy_id');
    }
}
