<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Asset;

class AssetHardwareDetail extends Model
{
    protected $fillable = ['asset_id', 'cpu', 'ram_mb', 'storage_gb', 'disk_total_gb', 'disk_free_gb', 'operating_system', 'bios_version', 'specifications'];
    protected $casts = ['specifications' => 'array'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
}
