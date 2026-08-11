<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Asset;
use App\Models\Company;
use App\Models\Department;
use App\Models\Location;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\Traits\BelongsToTenant;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $password
 * @property int|null $department_id
 * @property int|null $location_id
 * @property string|null $employee_number
 * @property string|null $phone
 * @property bool|null $is_active
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, BelongsToTenant;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_id',
        'name',
        'email',
        'password',
        'department_id',
        'location_id',
        'employee_number',
        'phone',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function canBypassTenant(): bool
    {
        return $this->hasAnyRole(['Super Admin', 'MSP Administrator']);
    }

    public function assignedAssets(): HasMany
    {
        return $this->hasMany(Asset::class, 'assigned_to');
    }

    public function requestedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'requester_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    public function ticketComments(): HasMany
    {
        return $this->hasMany(TicketComment::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'model_has_roles', 'model_id', 'role_id')
            ->wherePivot('model_type', self::class);
    }

    public function hasRole(string $role): bool
    {
        return $this->roles->contains('name', $role);
    }

    public function hasAnyRole(array $roles): bool
    {
        return $this->roles->whereIn('name', $roles)->isNotEmpty();
    }

    public function getAllPermissions(): \Illuminate\Support\Collection
    {
        return $this->roles->loadMissing('permissions')
            ->flatMap(fn (Role $role) => $role->permissions)
            ->unique('id');
    }

    public function hasPermissionTo(string $permission): bool
    {
        return $this->getAllPermissions()->contains('name', $permission);
    }

    public function assignRole(string|Role $role): self
    {
        if (is_string($role)) {
            $role = Role::firstWhere('name', $role);
        }

        if ($role instanceof Role) {
            $this->roles()->syncWithoutDetaching([$role->id => ['model_type' => self::class]]);
        }

        return $this;
    }

    public function syncRoles(array $roles): self
    {
        $roleIds = Role::whereIn('name', $roles)
            ->orWhereIn('id', array_filter($roles, fn ($item) => is_numeric($item)))
            ->pluck('id')
            ->all();

        $sync = [];
        foreach ($roleIds as $roleId) {
            $sync[$roleId] = ['model_type' => self::class];
        }

        $this->roles()->sync($sync);

        return $this;
    }
}
