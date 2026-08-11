<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KbArticle extends Model
{
    use HasFactory;

    protected $table = 'kb_articles';
    protected $fillable = ['category_id','title','body','slug','published','views'];

    public function category()
    {
        return $this->belongsTo(KbCategory::class, 'category_id');
    }

    public function viewsRecords()
    {
        return $this->hasMany(ArticleView::class, 'article_id');
    }

    // simple DB search
    public static function search(string $q)
    {
        return self::where('title','like','%'.$q.'%')->orWhere('body','like','%'.$q.'%')->orWhere('slug','like','%'.$q.'%');
    }
}
