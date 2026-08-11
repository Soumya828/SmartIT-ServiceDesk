@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Software Packages</h3>
    <div class="mb-2"><a href="{{ route('deployments.packages.create') }}" class="btn btn-sm btn-primary">Upload Package</a></div>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>Name</th><th>Version</th><th>Uploaded</th></tr></thead>
            <tbody>
                @foreach($packages as $p)
                <tr><td>{{ $p->name }}</td><td>{{ $p->version }}</td><td>{{ $p->created_at->toDateString() }}</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $packages->links() }}
    </div>
</div>
@endsection
