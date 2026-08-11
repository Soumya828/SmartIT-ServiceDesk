@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Critical Findings</h3>
    <div class="card p-3">
        <ul>@foreach($vulnerabilities as $v)<li>{{ $v->cve_id }} — {{ $v->title }} (CVSS: {{ $v->cvss }})</li>@endforeach</ul>
    </div>
</div>
@endsection
