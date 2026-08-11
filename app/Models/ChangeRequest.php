<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChangeRequest extends Model
{
    protected $fillable = ['change_number','title','description','change_type','risk_level','requested_by','assigned_to','planned_start','planned_end','implementation_plan','backout_plan','status','cab_required','submitted_at','closed_at'];

    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requested_by'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function approvals() { return $this->hasMany(ChangeApproval::class); }
}
