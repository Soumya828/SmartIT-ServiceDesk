<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NetworkScan extends Model
{
    protected $fillable = ['name', 'range', 'performed_by', 'started_at', 'finished_at', 'results_count'];

    public function devices(): HasMany { return $this->hasMany(DiscoveredDevice::class, 'network_scan_id'); }
    public function performedBy() { return $this->belongsTo(\App\Models\User::class, 'performed_by'); }
}
