@extends('layouts.app')
@section('title', 'Permissions')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Permissions</div>
        <h1>Permissions</h1>
    </div>
    <div class="report-actions">
        <a href="{{ route('permissions.create') }}" class="btn btn-primary">Create permission</a>
    </div>
</div>

<div class="report-paper">
    <table class="table report-table">
        <thead><tr><th>Permission</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach($permissions as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>
                        <a href="{{ route('permissions.edit', $p) }}" class="btn btn-sm btn-light">Edit</a>
                        <form method="POST" action="{{ route('permissions.destroy', $p) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-light">Delete</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
