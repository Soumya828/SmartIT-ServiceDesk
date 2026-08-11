<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchApproval extends Model
{
    use HasFactory;

    protected $fillable = ['patch_id','requested_by','status','notes','decided_at'];

    public function patch()
    {
        return $this->belongsTo(Patch::class);
    }
}
