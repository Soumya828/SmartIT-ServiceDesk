@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Knowledge Base</h3>
    <div class="mb-3">
        <form action="{{ route('kb.search') }}" method="GET" class="d-flex"><input name="q" class="form-control me-2" placeholder="Search articles and FAQs"><button class="btn btn-primary">Search</button></form>
    </div>
    <div class="row">
        <div class="col-md-8">
            <h5>Recent Articles</h5>
            <ul>@foreach($recent as $r)<li><a href="{{ route('kb.articles.show', $r) }}">{{ $r->title }}</a></li>@endforeach</ul>
            <h5>FAQs</h5>
            <ul>@foreach($faqs as $f)<li>{{ $f->question }}</li>@endforeach</ul>
        </div>
        <div class="col-md-4">
            <h5>Categories</h5>
            <ul>@foreach($categories as $c)<li>{{ $c->name }} ({{ $c->articles_count }})</li>@endforeach</ul>
        </div>
    </div>
</div>
@endsection
