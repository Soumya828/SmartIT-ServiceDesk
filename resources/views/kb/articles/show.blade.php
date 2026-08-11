@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>{{ $article->title }}</h3>
    <div class="mb-3 text-muted">Views: {{ $article->views }} | Published: {{ $article->published ? 'Yes' : 'No' }}</div>
    <div class="card"><div class="card-body">{!! $article->body !!}</div></div>

    @if($ticketSuggestions && $ticketSuggestions->count())
        <div class="mt-4"><h5>Related Tickets</h5><ul>@foreach($ticketSuggestions as $t)<li><a href="#">{{ $t->title }}</a></li>@endforeach</ul></div>
    @endif
</div>
@endsection
