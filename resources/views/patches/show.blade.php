@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>{{ $patch->patch_id }} — {{ $patch->title }}</h3>
    <div class="card p-3">
        <p>{{ $patch->description }}</p>
        <p><strong>Product:</strong> {{ $patch->product }} — <strong>Severity:</strong> {{ $patch->severity }}</p>
        <h6>Devices</h6>
        <ul>
            @foreach($patch->devices as $pd)
                <li>Device {{ $pd->device_id }} — {{ $pd->status }} @if($pd->applied_at) (applied {{ $pd->applied_at->diffForHumans() }}) @endif</li>
            @endforeach
        </ul>
        <form method="POST" action="{{ route('patches.approvals.request', $patch) }}">@csrf<button class="btn btn-sm btn-warning">Request Approval</button></form>
    </div>
</div>
@endsection
