<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleView extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'article_views';
    protected $fillable = ['article_id','user_id','ip','viewed_at'];

    public function article()
    {
        return $this->belongsTo(KbArticle::class, 'article_id');
    }
}
