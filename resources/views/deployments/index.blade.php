@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Deployments</h3>
    <div class="mb-2"><a href="{{ route('deployments.create') }}" class="btn btn-sm btn-primary">New Deployment</a></div>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>ID</th><th>Package</th><th>Scheduled</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach($deployments as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->package->name ?? '-' }}</td>
                    <td>{{ $d->scheduled_at?->format('Y-m-d H:i') }}</td>
                    <td>{{ $d->status }}</td>
                    <td><a href="{{ route('deployments.show', $d) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $deployments->links() }}
    </div>
</div>
@endsection
