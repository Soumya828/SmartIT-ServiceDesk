@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>FAQs</h3>
    @foreach($faqs as $f)
        <div class="mb-3"><strong>{{ $f->question }}</strong><div>{{ $f->answer }}</div></div>
    @endforeach
    <div>{{ $faqs->links() }}</div>
</div>
@endsection
