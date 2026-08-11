<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SoftwareInstallation;

class SoftwareLicense extends Model
{
    use SoftDeletes;
    protected $fillable = ['software_name', 'publisher', 'license_key', 'license_type', 'seats_purchased', 'seats_used', 'total_licenses', 'expires_at', 'expiry_date', 'status', 'created_by', 'updated_by'];
    protected $casts = ['expires_at' => 'date', 'expiry_date' => 'date'];
    public function installations(): HasMany { return $this->hasMany(SoftwareInstallation::class); }
}
