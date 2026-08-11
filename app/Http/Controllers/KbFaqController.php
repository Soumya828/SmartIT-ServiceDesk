<?php

namespace App\Http\Controllers;

use App\Models\KbFaq;
use Illuminate\Http\Request;

class KbFaqController extends Controller
{
    public function index()
    {
        $faqs = KbFaq::latest()->paginate(20);
        return view('kb.faqs.index', compact('faqs'));
    }
}
