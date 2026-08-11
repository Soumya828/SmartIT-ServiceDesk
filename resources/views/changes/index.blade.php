@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Change Requests</h3>
    <a href="{{ route('changes.create') }}" class="btn btn-primary mb-2">Create Change</a>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>Change #</th><th>Title</th><th>Status</th><th>Requested by</th><th></th></tr></thead>
            <tbody>
            @foreach($changes as $c)
                <tr>
                    <td><a href="{{ route('changes.show', $c) }}">{{ $c->change_number }}</a></td>
                    <td>{{ $c->title }}</td>
                    <td>{{ $c->status }}</td>
                    <td>{{ optional($c->requester)->name ?? '-' }}</td>
                    <td>{{ $c->created_at->toDateString() }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $changes->links() }}
    </div>
</div>
@endsection
