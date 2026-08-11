@extends('layouts.app')
@section('title', 'Edit role')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Roles</div>
        <h1>Edit role</h1>
    </div>
    <div class="report-actions">
        <a href="{{ route('roles.index') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="report-paper">
    <form method="POST" action="{{ route('roles.update', $role) }}">@csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Role name</label>
            <input name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Permissions</label>
            <div class="row g-2">
                @foreach($permissions as $permission)
                    <div class="col-md-6">
                        <label class="checkbox-inline">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked($role->permissions->contains($permission))>
                            {{ $permission->name }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
