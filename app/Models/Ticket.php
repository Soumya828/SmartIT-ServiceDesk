<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Department;
use App\Models\TicketAttachment;
use App\Models\TicketCategory;
use App\Models\TicketComment;
use App\Models\TicketPriority;
use App\Models\TicketSlaLog;
use App\Models\TicketStatus;
use App\Models\User;
use App\Models\Asset;

/**
 * @property int $id
 * @property string $ticket_number
 * @property string|null $automation_key
 * @property string|null $subject
 * @property string|null $description
 * @property string|null $source
 * @property string|null $impact
 * @property string|null $urgency
 * @property \Illuminate\Support\Carbon|null $due_at
 * @property \Illuminate\Support\Carbon|null $response_due_at
 * @property \Illuminate\Support\Carbon|null $resolution_due_at
 * @property \Illuminate\Support\Carbon|null $sla_breached_at
 * @property int|null $requester_id
 * @property int|null $assigned_to
 * @property int|null $asset_id
 * @property int|null $category_id
 * @property int|null $priority_id
 * @property int|null $status_id
 * @property int|null $department_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $first_response_at
 * @property \Illuminate\Support\Carbon|null $resolved_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property string|null $resolution_note
 * @property \Illuminate\Support\Carbon|null $created_at
 */
class Ticket extends Model
{
    use SoftDeletes;

    protected $fillable = ['ticket_number', 'automation_key', 'subject', 'description', 'source', 'impact', 'urgency', 'due_at', 'response_due_at', 'resolution_due_at', 'sla_breached_at', 'requester_id', 'assigned_to', 'asset_id', 'category_id', 'priority_id', 'status_id', 'department_id', 'created_by', 'updated_by', 'first_response_at', 'resolved_at', 'closed_at', 'resolution_note'];
    protected $casts = ['due_at' => 'datetime', 'response_due_at' => 'datetime', 'resolution_due_at' => 'datetime', 'sla_breached_at' => 'datetime', 'first_response_at' => 'datetime', 'resolved_at' => 'datetime', 'closed_at' => 'datetime'];
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requester_id'); }
    public function assignedUser(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function category(): BelongsTo { return $this->belongsTo(TicketCategory::class, 'category_id'); }
    public function priority(): BelongsTo { return $this->belongsTo(TicketPriority::class, 'priority_id'); }
    public function status(): BelongsTo { return $this->belongsTo(TicketStatus::class); }
    public function department(): BelongsTo { return $this->belongsTo(Department::class); }
    public function comments(): HasMany { return $this->hasMany(TicketComment::class); }
    public function attachments(): HasMany { return $this->hasMany(TicketAttachment::class); }
    public function slaLogs(): HasMany { return $this->hasMany(TicketSlaLog::class); }
}
