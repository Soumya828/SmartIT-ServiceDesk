<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarrantyRecord extends Model
{
    protected $fillable = ['asset_id', 'provider', 'warranty_number', 'starts_at', 'ends_at', 'coverage_details'];
    protected $casts = ['starts_at' => 'date', 'ends_at' => 'date'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
}
