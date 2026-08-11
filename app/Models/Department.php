<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Asset;
use App\Models\Company;
use App\Models\Ticket;
use App\Models\Traits\BelongsToTenant;

class Department extends Model
{
    use SoftDeletes, BelongsToTenant;

    protected $fillable = ['company_id', 'name', 'code', 'manager_id', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function manager(): BelongsTo { return $this->belongsTo(User::class, 'manager_id'); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function users(): HasMany { return $this->hasMany(User::class); }
    public function assets(): HasMany { return $this->hasMany(Asset::class); }
    public function tickets(): HasMany { return $this->hasMany(Ticket::class); }
}
