<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RestrictedSoftware extends Model
{
    use SoftDeletes;

    protected $table = 'restricted_software';
    protected $fillable = ['software_name', 'publisher', 'reason', 'is_active', 'created_by', 'updated_by'];
    protected $casts = ['is_active' => 'boolean'];
}
