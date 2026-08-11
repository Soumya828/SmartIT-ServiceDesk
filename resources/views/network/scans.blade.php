@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Scan History</h3>
    <div class="card mt-3 p-3">
        <table class="table table-sm">
            <thead><tr><th>When</th><th>Name / Range</th><th>Results</th><th>By</th></tr></thead>
            <tbody>
                @foreach($scans as $s)
                <tr>
                    <td>{{ $s->created_at->toDateTimeString() }}</td>
                    <td>{{ $s->name ?? $s->range }}</td>
                    <td>{{ $s->results_count }}</td>
                    <td>{{ optional($s->performedBy)->name ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $scans->links() }}
    </div>
</div>
@endsection
