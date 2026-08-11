@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Patch Compliance Report</h3>
    <div class="card p-3">
        <p><strong>Total records:</strong> {{ $total }}</p>
        <p><strong>Applied:</strong> {{ $applied }}</p>
        <p><strong>Compliance:</strong> {{ $compliance }}%</p>
        <p><strong>Missing:</strong> {{ $missing }}</p>
        <p><strong>Critical patches:</strong> {{ $critical }}</p>
    </div>
</div>
@endsection
