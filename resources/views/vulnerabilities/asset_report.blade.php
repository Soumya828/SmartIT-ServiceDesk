@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Asset Risk Report — {{ $asset->name ?? $asset->id }}</h3>
    <div class="card p-3">
        <p><strong>Risk Score:</strong> {{ $riskScore }}</p>
        <h6>Vulnerabilities</h6>
        <ul>@foreach($vulns as $v)<li>{{ $v->cve_id }} — {{ $v->title }} ({{ $v->pivot->status }})</li>@endforeach</ul>
    </div>
</div>
@endsection
