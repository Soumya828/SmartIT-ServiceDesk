<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetChangeLog extends Model
{
    protected $fillable = ['asset_id', 'changed_by', 'field', 'old_value', 'new_value'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
    public function changedBy(): BelongsTo { return $this->belongsTo(User::class, 'changed_by'); }
}
