<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\AgentAlert;
use App\Models\AgentHeartbeat;
use App\Models\Asset;

/**
 * @property int $id
 * @property string $agent_uuid
 * @property int|null $asset_id
 * @property string|null $hostname
 * @property string|null $version
 * @property string|null $platform
 * @property string|null $status
 * @property string|null $health_state
 * @property \Illuminate\Support\Carbon|null $last_seen_at
 * @property string|null $api_token_hash
 * @property array|null $metadata
 */
class Agent extends Model
{
    use SoftDeletes;

    protected $fillable = ['agent_uuid', 'asset_id', 'hostname', 'version', 'platform', 'status', 'last_seen_at', 'api_token_hash', 'metadata'];
    protected $hidden = ['api_token_hash'];
    protected $casts = ['last_seen_at' => 'datetime', 'metadata' => 'array'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
    public function heartbeats(): HasMany { return $this->hasMany(AgentHeartbeat::class); }
    public function alerts(): HasMany { return $this->hasMany(AgentAlert::class); }
}
