@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Dependencies for {{ $ci->ci_tag }} — {{ $ci->name }}</h3>
    <div class="card mt-3 p-3">
        <h6>Direct relationships</h6>
        @if($ci->relationships->isNotEmpty())
            <ul>
            @foreach($ci->relationships as $r)
                <li>{{ $r->relationship_type ?? 'related' }} → <a href="{{ route('cmdb.cis.show', $r->related) }}">{{ $r->related->ci_tag }}</a></li>
            @endforeach
            </ul>
        @else
            <div class="empty-state">No dependencies recorded.</div>
        @endif
    </div>
</div>
@endsection
