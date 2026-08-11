<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Asset;
use App\Models\User;

class AssetAssignmentHistory extends Model
{
    protected $fillable = ['asset_id', 'event_type', 'user_id', 'transferred_to', 'department_id', 'location_id', 'assigned_at', 'returned_at', 'assigned_by', 'notes'];
    protected $casts = ['assigned_at' => 'datetime', 'returned_at' => 'datetime'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function transferredTo(): BelongsTo { return $this->belongsTo(User::class, 'transferred_to'); }
    public function assignedBy(): BelongsTo { return $this->belongsTo(User::class, 'assigned_by'); }
}
