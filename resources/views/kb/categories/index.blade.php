@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>KB Categories</h3>
    <ul class="list-group">
        @foreach($categories as $c)
            <li class="list-group-item"><a href="#">{{ $c->name }}</a> <span class="badge bg-secondary">{{ $c->articles_count }}</span></li>
        @endforeach
    </ul>
</div>
@endsection
