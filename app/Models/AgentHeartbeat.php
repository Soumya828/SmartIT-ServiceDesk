<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Agent;

class AgentHeartbeat extends Model
{
    protected $fillable = ['agent_id', 'recorded_at', 'ip_address', 'cpu_usage', 'memory_usage', 'memory_used_mb', 'disk_free_mb', 'disk_free_percent', 'antivirus_status'];
    protected $casts = ['recorded_at' => 'datetime', 'cpu_usage' => 'decimal:2', 'memory_usage' => 'decimal:2', 'disk_free_percent' => 'decimal:2'];
    public function agent(): BelongsTo { return $this->belongsTo(Agent::class); }
}
