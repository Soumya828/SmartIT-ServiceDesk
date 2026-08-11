@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Operational intelligence</div>
        <h1>Reports</h1>
        <p>Browse built-in ITSM and ITAM reports with date, location, and department filters.</p>
    </div>
</div>

<div class="report-card-grid">
    @foreach($reportTypes as $type => $label)
        <a href="{{ route('reports.show', $type) }}" class="report-card">
            <span class="report-card-icon">◫</span>
            <span>
                <strong>{{ $label }}</strong>
                <small>Filterable insights and printable summaries</small>
            </span>
            <b>→</b>
        </a>
    @endforeach
</div>
@endsection
