<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\AutomationRule;

class AutomationAction extends Model
{
    protected $fillable = ['automation_rule_id', 'action_type', 'configuration', 'sort_order'];
    protected $casts = ['configuration' => 'array'];
    public function rule(): BelongsTo { return $this->belongsTo(AutomationRule::class, 'automation_rule_id'); }
}
