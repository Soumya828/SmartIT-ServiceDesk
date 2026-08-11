@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Impact Analysis — {{ $ci->ci_tag }} </h3>
    <div class="card mt-3 p-3">
        <p>Immediate dependents:</p>
        @if($dependents->isNotEmpty())
            <ul>
            @foreach($dependents as $d)
                <li><a href="{{ route('cmdb.cis.show', $d) }}">{{ $d->ci_tag }}</a> — asset: @if($d->asset)<a href="{{ route('assets.show', $d->asset) }}">{{ $d->asset->asset_tag }}</a>@else - @endif</li>
            @endforeach
            </ul>
        @else
            <div class="empty-state">No dependents found.</div>
        @endif
    </div>
</div>
@endsection
