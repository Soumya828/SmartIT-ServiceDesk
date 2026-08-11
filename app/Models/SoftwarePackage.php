<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoftwarePackage extends Model
{
    use HasFactory;

    protected $fillable = ['name','version','file_path','notes','uploaded_by'];

    public function deployments()
    {
        return $this->hasMany(Deployment::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
