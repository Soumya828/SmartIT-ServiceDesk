@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Vulnerability Dashboard</h3>
    <div class="row g-3">
        <div class="col-md-4"><div class="card p-3">Critical Findings<br><h4>{{ $critical }}</h4></div></div>
        <div class="col-md-4"><div class="card p-3">Total Vulnerabilities<br><h4>{{ $total }}</h4></div></div>
        <div class="col-md-4"><div class="card p-3">Recent Findings<br><ul>@foreach($recent as $r)<li>{{ $r->cve_id }} — {{ $r->title }}</li>@endforeach</ul></div></div>
    </div>
    <div class="mt-3"><a href="{{ route('vulnerabilities.index') }}" class="btn btn-sm btn-primary">View All Vulnerabilities</a></div>
</div>
@endsection
