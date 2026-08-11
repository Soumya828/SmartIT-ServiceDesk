@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Remediation Tracking</h3>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>ID</th><th>Vulnerability</th><th>Asset</th><th>Action</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($tasks as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ optional($t->vulnerability)->cve_id }}</td>
                    <td>{{ optional($t->asset)->id }}</td>
                    <td>{{ $t->action }}</td>
                    <td>{{ $t->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $tasks->links() }}
    </div>
</div>
@endsection
