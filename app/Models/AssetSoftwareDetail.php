<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Asset;

class AssetSoftwareDetail extends Model
{
    protected $fillable = ['asset_id', 'software_name', 'version', 'publisher', 'installed_at'];
    protected $casts = ['installed_at' => 'datetime'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
}
