<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ci extends Model
{
    protected $fillable = ['ci_tag','name','ci_type','asset_id','description','attributes'];
    protected $casts = ['attributes' => 'array'];

    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
    public function relationships(): HasMany { return $this->hasMany(CiRelationship::class, 'ci_id'); }
}
