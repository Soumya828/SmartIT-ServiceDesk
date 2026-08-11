<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProblemIncident extends Model
{
    use HasFactory;

    protected $table = 'problem_incident';
    protected $fillable = ['problem_id','incident_id'];

    public function problem()
    {
        return $this->belongsTo(Problem::class);
    }
}
