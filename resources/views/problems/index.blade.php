@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Problem List</h3>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>#</th><th>Title</th><th>Impact</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach($problems as $p)
                <tr>
                    <td>{{ $p->problem_number }}</td>
                    <td><a href="{{ route('problems.show', $p) }}">{{ $p->title }}</a></td>
                    <td>{{ $p->impact }}</td>
                    <td>{{ $p->status }}</td>
                    <td><a href="{{ route('problems.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $problems->links() }}
    </div>
</div>
@endsection
