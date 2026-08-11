<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Asset;
use App\Models\Company;
use App\Models\Traits\BelongsToTenant;

class Location extends Model
{
    use SoftDeletes, BelongsToTenant;

    protected $fillable = ['company_id', 'name', 'code', 'address_line_1', 'address_line_2', 'city', 'state', 'postal_code', 'country'];

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function users(): HasMany { return $this->hasMany(User::class); }
    public function assets(): HasMany { return $this->hasMany(Asset::class); }
}
