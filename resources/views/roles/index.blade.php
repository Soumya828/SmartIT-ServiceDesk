@extends('layouts.app')
@section('title', 'Roles')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Roles</div>
        <h1>Roles</h1>
    </div>
    <div class="report-actions">
        <a href="{{ route('roles.create') }}" class="btn btn-primary">Create role</a>
    </div>
</div>

<div class="report-paper">
    <table class="table report-table">
        <thead><tr><th>Role</th><th>Permissions</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->permissions->pluck('name')->join(', ') }}</td>
                    <td>
                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-light">Edit</a>
                        <form method="POST" action="{{ route('roles.destroy', $role) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-light">Delete</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
