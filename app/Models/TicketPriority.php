<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Ticket;
use App\Models\SlaPolicy;

class TicketPriority extends Model
{
    protected $fillable = ['name', 'level', 'response_time_minutes', 'resolution_time_minutes'];
    public function tickets(): HasMany { return $this->hasMany(Ticket::class, 'priority_id'); }
    public function slaPolicy(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(SlaPolicy::class, 'priority_id'); }
}
