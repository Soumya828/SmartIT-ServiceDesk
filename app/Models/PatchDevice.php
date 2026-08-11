<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchDevice extends Model
{
    use HasFactory;

    protected $table = 'patch_device';
    protected $fillable = ['patch_id','device_id','status','detected_at','applied_at','notes'];

    public function patch()
    {
        return $this->belongsTo(Patch::class);
    }
}
