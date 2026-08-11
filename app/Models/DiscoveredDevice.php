<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscoveredDevice extends Model
{
    protected $fillable = ['ip','mac','hostname','os','asset_id','network_scan_id','discovered_at','last_seen_at','meta'];
    protected $casts = ['meta' => 'array', 'discovered_at' => 'datetime', 'last_seen_at' => 'datetime'];

    public function scan(): BelongsTo { return $this->belongsTo(NetworkScan::class, 'network_scan_id'); }
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
}
