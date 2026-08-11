@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Search Results for "{{ $q }}"</h3>
    <div class="row">
        <div class="col-md-8">
            <h5>Articles</h5>
            @foreach($articleResults as $a)
                <div class="mb-2"><a href="{{ route('kb.articles.show',$a) }}">{{ $a->title }}</a></div>
            @endforeach
            <div>{{ $articleResults->links() }}</div>

            <h5 class="mt-4">FAQs</h5>
            @foreach($faqResults as $f)
                <div class="mb-1">{{ $f->question }}</div>
            @endforeach
        </div>
        <div class="col-md-4">
            @if($ticketSuggestions && count($ticketSuggestions))
                <h5>Related Tickets</h5>
                <ul>@foreach($ticketSuggestions as $t)<li>{{ $t->title }}</li>@endforeach</ul>
            @endif
        </div>
    </div>
</div>
@endsection
