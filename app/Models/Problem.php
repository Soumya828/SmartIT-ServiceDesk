<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Problem extends Model
{
    use HasFactory;

    protected $fillable = ['problem_number','title','description','impact','status','created_by','detected_at','resolved_at','resolution_summary'];

    public function rootCauses(): HasMany
    {
        return $this->hasMany(RootCause::class);
    }

    public function knownErrors(): HasMany
    {
        return $this->hasMany(KnownError::class);
    }

    public function problemIncidents(): HasMany
    {
        return $this->hasMany(ProblemIncident::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
