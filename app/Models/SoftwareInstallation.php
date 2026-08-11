<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Asset;
use App\Models\SoftwareLicense;

class SoftwareInstallation extends Model
{
    protected $fillable = ['software_license_id', 'asset_id', 'software_name', 'version', 'installed_at', 'uninstalled_at'];
    protected $casts = ['installed_at' => 'datetime', 'uninstalled_at' => 'datetime'];
    public function license(): BelongsTo { return $this->belongsTo(SoftwareLicense::class, 'software_license_id'); }
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
}
