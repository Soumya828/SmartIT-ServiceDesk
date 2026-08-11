@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>CI: {{ $ci->ci_tag }} — {{ $ci->name }}</h3>
    <div class="card mt-3 p-3">
        <p><strong>Type:</strong> {{ $ci->ci_type ?? '—' }}</p>
        <p><strong>Asset:</strong> @if($ci->asset)<a href="{{ route('assets.show', $ci->asset) }}">{{ $ci->asset->asset_tag }}</a>@else - @endif</p>
        <p><strong>Description:</strong> {{ $ci->description ?? '—' }}</p>
        <h6>Relationships</h6>
        @if($ci->relationships->isNotEmpty())
            <ul>
                @foreach($ci->relationships as $r)
                    <li>{{ $r->relationship_type ?? 'related' }} → <a href="{{ route('cmdb.cis.show', $r->related) }}">{{ $r->related->ci_tag }}</a> — {{ $r->related->name }}</li>
                @endforeach
            </ul>
        @else
            <div class="empty-state">No relationships recorded.</div>
        @endif
    </div>
</div>
@endsection
