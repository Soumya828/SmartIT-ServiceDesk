@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Problems Dashboard</h3>
    <div class="row g-3">
        <div class="col-md-4"><div class="card p-3">Open<br><h4>{{ $open }}</h4></div></div>
        <div class="col-md-4"><div class="card p-3">In Progress<br><h4>{{ $inProgress }}</h4></div></div>
        <div class="col-md-4"><div class="card p-3">Resolved<br><h4>{{ $resolved }}</h4></div></div>
    </div>
    <div class="mt-3"><a href="{{ route('problems.index') }}" class="btn btn-sm btn-primary">View All Problems</a></div>
</div>
@endsection
