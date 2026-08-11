<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KbFaq extends Model
{
    use HasFactory;

    protected $table = 'kb_faqs';
    protected $fillable = ['question','answer'];
}
