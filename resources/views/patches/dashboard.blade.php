@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Patching Dashboard</h3>
    <div class="row g-3">
        <div class="col-md-4"><div class="card p-3">Missing Patches<br><h4>{{ $missing ?? 0 }}</h4></div></div>
        <div class="col-md-4"><div class="card p-3">Critical Patches<br><h4>{{ $critical ?? 0 }}</h4></div></div>
        <div class="col-md-4"><div class="card p-3">Compliance<br><h4>{{ $compliance ?? 0 }}%</h4></div></div>
    </div>
    <div class="mt-3"><a href="{{ route('patches.index') }}" class="btn btn-sm btn-primary">View Patches</a></div>
</div>
@endsection
