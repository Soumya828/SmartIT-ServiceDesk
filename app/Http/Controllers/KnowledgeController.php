<?php

namespace App\Http\Controllers;

use App\Models\KbCategory;
use App\Models\KbArticle;
use App\Models\KbFaq;
use Illuminate\Http\Request;

class KnowledgeController extends Controller
{
    public function home()
    {
        $categories = KbCategory::withCount('articles')->get();
        $recent = KbArticle::latest()->limit(6)->get();
        $faqs = KbFaq::latest()->limit(6)->get();
        return view('kb.home', compact('categories','recent','faqs'));
    }

    public function search(Request $request)
    {
        $q = $request->input('q');
        $articleResults = KbArticle::search($q)->where('published',true)->paginate(20);
        $faqResults = KbFaq::where('question','like','%'.$q.'%')->orWhere('answer','like','%'.$q.'%')->get();

        // related ticket suggestions: simple title match
        $ticketSuggestions = [];
        if(class_exists(\App\Models\Ticket::class) && $q){
            $ticketSuggestions = \App\Models\Ticket::where('title','like','%'.$q.'%')->limit(5)->get();
        }

        return view('kb.search.results', compact('q','articleResults','faqResults','ticketSuggestions'));
    }
}
