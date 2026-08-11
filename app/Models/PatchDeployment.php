<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchDeployment extends Model
{
    use HasFactory;

    protected $fillable = ['patch_id','status','scheduled_at','created_by','notes'];

    public function patch()
    {
        return $this->belongsTo(Patch::class);
    }

    public function targets()
    {
        return $this->hasMany(PatchDeploymentTarget::class);
    }
}
