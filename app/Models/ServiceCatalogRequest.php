<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceCatalogRequest extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $table = 'service_catalog_requests';

    protected $fillable = [
        'company_id',
        'request_number',
        'service_type',
        'subject',
        'description',
        'requester_id',
        'assigned_to',
        'priority_id',
        'status',
        'approval_status',
        'fulfillment_status',
        'response_due_at',
        'resolution_due_at',
        'sla_breached_at',
        'approved_at',
        'fulfilled_at',
        'fulfilled_by',
        'approval_notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'response_due_at' => 'datetime',
        'resolution_due_at' => 'datetime',
        'sla_breached_at' => 'datetime',
        'approved_at' => 'datetime',
        'fulfilled_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function priority()
    {
        return $this->belongsTo(TicketPriority::class, 'priority_id');
    }

    public function approvals()
    {
        return $this->hasMany(ServiceCatalogApproval::class, 'request_id');
    }

    public function fulfilledBy()
    {
        return $this->belongsTo(User::class, 'fulfilled_by');
    }

    public static function serviceTypes(): array
    {
        return [
            'New User Request',
            'Software Request',
            'Hardware Request',
            'Email Access Request',
            'VPN Request',
        ];
    }
}
