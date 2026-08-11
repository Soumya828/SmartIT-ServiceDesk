<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Ticket;

class TicketSlaLog extends Model
{
    protected $fillable = ['ticket_id', 'event', 'occurred_at', 'elapsed_minutes', 'notes'];
    protected $casts = ['occurred_at' => 'datetime'];
    public function ticket(): BelongsTo { return $this->belongsTo(Ticket::class); }
}
