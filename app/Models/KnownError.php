<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KnownError extends Model
{
    use HasFactory;

    protected $fillable = ['problem_id','error_code','description','workaround'];

    public function problem()
    {
        return $this->belongsTo(Problem::class);
    }
}
