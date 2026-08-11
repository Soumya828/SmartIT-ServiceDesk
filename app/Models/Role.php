<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Permission;
use App\Models\User;

/**
 * @property int $id
 * @property string $name
 * @property string|null $guard_name
 */
class Role extends Model
{
    protected $fillable = ['name', 'guard_name'];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_has_permissions');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'model_has_roles', 'role_id', 'model_id')
            ->wherePivot('model_type', User::class);
    }

    public function syncPermissions(array $permissions): self
    {
        $permissionIds = Permission::whereIn('id', $permissions)->pluck('id')->all();
        $sync = [];

        foreach ($permissionIds as $permissionId) {
            $sync[$permissionId] = [];
        }

        $this->permissions()->sync($sync);

        return $this;
    }
}
