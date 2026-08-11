@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Deployment #{{ $deployment->id }}</h3>
    <div class="card p-3">
        <p><strong>Status:</strong> {{ $deployment->status }}</p>
        <h6>Targets</h6>
        <ul>@foreach($deployment->targets as $t)<li>Device {{ $t->device_id }} — {{ $t->status }}</li>@endforeach</ul>
    </div>
</div>
@endsection
