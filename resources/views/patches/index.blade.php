@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Patch Inventory</h3>
    <div class="mb-2"><a href="{{ route('patches.create') }}" class="btn btn-sm btn-primary">Add Patch</a></div>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>Patch ID</th><th>Title</th><th>Product</th><th>Severity</th><th></th></tr></thead>
            <tbody>
                @foreach($patches as $p)
                <tr>
                    <td>{{ $p->patch_id }}</td>
                    <td><a href="{{ route('patches.show', $p) }}">{{ $p->title }}</a></td>
                    <td>{{ $p->product }}</td>
                    <td>{{ $p->severity }}</td>
                    <td></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $patches->links() }}
    </div>
</div>
@endsection
