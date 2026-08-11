@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Change Calendar</h3>
    <div class="card p-3">
        <ul>
            @foreach($changes as $c)
                <li>{{ $c->planned_start?->format('d M Y') ?? '-' }} — <a href="{{ route('changes.show', $c) }}">{{ $c->change_number }} {{ $c->title }}</a></li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
