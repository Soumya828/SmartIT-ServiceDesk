<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CiRelationship extends Model
{
    protected $fillable = ['ci_id','related_ci_id','relationship_type','notes'];

    public function ci(): BelongsTo { return $this->belongsTo(Ci::class, 'ci_id'); }
    public function related(): BelongsTo { return $this->belongsTo(Ci::class, 'related_ci_id'); }
}
