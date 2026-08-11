<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Agent;
use App\Models\User;

/**
 * @property int $id
 * @property int $agent_id
 * @property string $type
 * @property string $severity
 * @property string $title
 * @property string|null $message
 * @property \\Illuminate\\Support\\Carbon|null $occurred_at
 */
class AgentAlert extends Model
{
    protected $fillable = ['agent_id', 'type', 'severity', 'title', 'message', 'occurred_at', 'resolved_at', 'resolved_by'];
    protected $casts = ['occurred_at' => 'datetime', 'resolved_at' => 'datetime'];
    public function agent(): BelongsTo { return $this->belongsTo(Agent::class); }
    public function resolvedBy(): BelongsTo { return $this->belongsTo(User::class, 'resolved_by'); }
}
