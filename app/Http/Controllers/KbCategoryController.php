<?php

namespace App\Http\Controllers;

use App\Models\KbCategory;
use Illuminate\Http\Request;

class KbCategoryController extends Controller
{
    public function index()
    {
        $categories = KbCategory::withCount('articles')->get();
        return view('kb.categories.index', compact('categories'));
    }
}
