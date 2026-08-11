<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Asset;

class AssetNetworkDetail extends Model
{
    protected $fillable = ['asset_id', 'mac_address', 'ip_address', 'network_name', 'subnet', 'gateway'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
}
