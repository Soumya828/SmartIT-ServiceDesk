<?php

namespace App\Http\Controllers;

use App\Models\KbArticle;
use App\Models\ArticleView;
use Illuminate\Http\Request;

class KbArticleController extends Controller
{
    public function index()
    {
        $articles = KbArticle::latest()->paginate(20);
        return view('kb.articles.index', compact('articles'));
    }

    public function show(KbArticle $article, Request $request)
    {
        // track view
        $ip = $request->ip();
        ArticleView::create(['article_id'=>$article->id,'user_id'=>auth()->id() ?? null,'ip'=>$ip,'viewed_at'=>now()]);
        $article->increment('views');

        // related ticket suggestions (simple)
        $ticketSuggestions = [];
        if(class_exists(\App\Models\Ticket::class)){
            $ticketSuggestions = \App\Models\Ticket::where('title','like','%'.$article->title.'%')->limit(5)->get();
        }

        return view('kb.articles.show', compact('article','ticketSuggestions'));
    }
}
