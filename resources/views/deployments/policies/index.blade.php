@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Deployment Policies</h3>
    <div class="mb-2"><a href="{{ route('deployments.policies.create') }}" class="btn btn-sm btn-primary">New Policy</a></div>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>Name</th><th>Require Approval</th></tr></thead>
            <tbody>
                @foreach($policies as $p)
                <tr><td>{{ $p->name }}</td><td>{{ $p->require_approval ? 'Yes' : 'No' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
