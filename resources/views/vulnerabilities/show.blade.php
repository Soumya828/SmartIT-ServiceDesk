@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>{{ $vulnerability->cve_id }} — {{ $vulnerability->title }}</h3>
    <div class="card p-3">
        <p>{{ $vulnerability->description }}</p>
        <p><strong>CVSS:</strong> {{ $vulnerability->cvss }} — <strong>Risk:</strong> {{ $vulnerability->risk_score }}</p>
        <h6>Affected Assets</h6>
        <ul>@foreach($vulnerability->assets as $a)<li>{{ $a->id }} — {{ $a->name ?? 'Asset' }} ({{ $a->pivot->status }})</li>@endforeach</ul>
        <h6>Remediation Tasks</h6>
        <ul>@foreach($vulnerability->remediationTasks as $t)<li>{{ $t->action }} — {{ $t->status }}</li>@endforeach</ul>
        <form method="POST" action="{{ route('vulnerabilities.remediation.store', $vulnerability) }}">@csrf
            <div class="row g-2"><div class="col-md-6"><input name="action" class="form-control" placeholder="Remediation action" required></div><div class="col-md-2"><input name="asset_id" class="form-control" placeholder="Asset ID"></div><div class="col-md-2"><input name="due_at" type="datetime-local" class="form-control"></div><div class="col-md-2 text-end"><button class="btn btn-primary">Create Task</button></div></div>
        </form>
    </div>
</div>
@endsection
