<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChangeApproval extends Model
{
    protected $fillable = ['change_request_id','approver_id','decision','comments','decided_at'];

    public function change(): BelongsTo { return $this->belongsTo(ChangeRequest::class, 'change_request_id'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approver_id'); }
}
