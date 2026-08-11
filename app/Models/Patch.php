<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patch extends Model
{
    use HasFactory;

    protected $fillable = ['patch_id','title','description','severity','product','version','released_at'];

    public function devices()
    {
        return $this->hasMany(PatchDevice::class);
    }

    public function approvals()
    {
        return $this->hasMany(PatchApproval::class);
    }

    public function deployments()
    {
        return $this->hasMany(PatchDeployment::class);
    }
}
