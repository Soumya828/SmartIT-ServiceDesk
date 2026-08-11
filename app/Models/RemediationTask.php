<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RemediationTask extends Model
{
    use HasFactory;

    protected $fillable = ['vulnerability_id','asset_id','status','action','assigned_to','due_at','resolved_at'];

    public function vulnerability()
    {
        return $this->belongsTo(Vulnerability::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
