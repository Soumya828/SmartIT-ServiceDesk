<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\AutomationAction;
use App\Models\User;

class AutomationRule extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'description', 'event', 'conditions', 'is_active', 'created_by', 'updated_by'];
    protected $casts = ['conditions' => 'array', 'is_active' => 'boolean'];
    public function actions(): HasMany { return $this->hasMany(AutomationAction::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function updater(): BelongsTo { return $this->belongsTo(User::class, 'updated_by'); }
}
