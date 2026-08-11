@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Patch Deployments</h3>
    <div class="mb-2"><a href="{{ route('patches.deployments.create') }}" class="btn btn-sm btn-primary">Schedule Deployment</a></div>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>ID</th><th>Patch</th><th>Scheduled</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($deployments as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->patch->patch_id ?? '-' }}</td>
                    <td>{{ $d->scheduled_at?->format('Y-m-d H:i') }}</td>
                    <td>{{ $d->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $deployments->links() }}
    </div>
</div>
@endsection
