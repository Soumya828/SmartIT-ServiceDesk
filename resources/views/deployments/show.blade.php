@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Deployment #{{ $deployment->id }} — {{ $deployment->package->name ?? 'Package' }}</h3>
    <div class="card p-3">
        <p><strong>Status:</strong> {{ $deployment->status }}</p>
        <p><strong>Scheduled:</strong> {{ $deployment->scheduled_at?->format('Y-m-d H:i') }}</p>
        <h6>Targets</h6>
        <ul>
            @foreach($deployment->targets as $t)
                <li>Agent: {{ $t->target_id }} — Status: {{ $t->status }} @if($t->last_message) — {{ $t->last_message }} @endif</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
