<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Agent;
use App\Models\AssetAssignmentHistory;
use App\Models\AssetChangeLog;
use App\Models\AssetHardwareDetail;
use App\Models\AssetNetworkDetail;
use App\Models\AssetSoftwareDetail;
use App\Models\Company;
use App\Models\Department;
use App\Models\Location;
use App\Models\SoftwareInstallation;
use App\Models\Ticket;
use App\Models\User;
use App\Models\WarrantyRecord;
use App\Models\Traits\BelongsToTenant;

/**
 * @property int $id
 * @property string $asset_tag
 * @property string|null $name
 * @property string|null $asset_type
 * @property string|null $serial_number
 * @property string|null $hostname
 * @property string|null $status
 * @property string|null $manufacturer
 * @property string|null $model
 * @property string|null $os_name
 * @property string|null $os_version
 * @property int|null $department_id
 * @property int|null $location_id
 * @property int|null $assigned_user_id
 * @property int|null $assigned_to
 * @property \Illuminate\Support\Carbon|null $purchased_at
 * @property \Illuminate\Support\Carbon|null $purchase_date
 * @property \Illuminate\Support\Carbon|null $warranty_expiry_date
 * @property \Illuminate\Support\Carbon|null $last_seen_at
 * @property \Illuminate\Support\Carbon|null $retired_at
 * @property string|null $notes
 */
class Asset extends Model
{
    use SoftDeletes, BelongsToTenant;

    protected $fillable = ['company_id', 'asset_tag', 'name', 'asset_type', 'serial_number', 'hostname', 'status', 'manufacturer', 'model', 'os_name', 'os_version', 'department_id', 'location_id', 'assigned_user_id', 'assigned_to', 'purchased_at', 'purchase_date', 'warranty_expiry_date', 'last_seen_at', 'retired_at', 'notes', 'created_by', 'updated_by'];
    protected $casts = ['purchased_at' => 'date', 'purchase_date' => 'date', 'warranty_expiry_date' => 'date', 'last_seen_at' => 'datetime', 'retired_at' => 'date'];

    public function hardwareDetail(): HasOne { return $this->hasOne(AssetHardwareDetail::class); }
    public function softwareDetails(): HasMany { return $this->hasMany(AssetSoftwareDetail::class); }
    public function networkDetails(): HasMany { return $this->hasMany(AssetNetworkDetail::class); }
    public function softwareInstallations(): HasMany { return $this->hasMany(SoftwareInstallation::class); }
    public function tickets(): HasMany { return $this->hasMany(Ticket::class); }
    public function agents(): HasMany { return $this->hasMany(Agent::class); }
    public function assignmentHistories(): HasMany { return $this->hasMany(AssetAssignmentHistory::class); }
    public function changeLogs(): HasMany { return $this->hasMany(AssetChangeLog::class); }
    public function warrantyRecords(): HasMany { return $this->hasMany(WarrantyRecord::class); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function department(): BelongsTo { return $this->belongsTo(Department::class); }
    public function location(): BelongsTo { return $this->belongsTo(Location::class); }
    public function assignedUser(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function assignedUserAccount(): BelongsTo { return $this->belongsTo(User::class, 'assigned_user_id'); }
    public function ci(): HasOne { return $this->hasOne(\App\Models\Ci::class, 'asset_id'); }
}
