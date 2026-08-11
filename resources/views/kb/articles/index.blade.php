@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Articles</h3>
    @foreach($articles as $a)
        <div class="card mb-2"><div class="card-body"><h5><a href="{{ route('kb.articles.show',$a) }}">{{ $a->title }}</a></h5><p class="text-muted">{{ Str::limit(strip_tags($a->body),150) }}</p></div></div>
    @endforeach
    <div>{{ $articles->links() }}</div>
</div>
@endsection
