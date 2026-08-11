@extends('layouts.app')
@section('title', 'Create role')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Roles</div>
        <h1>Create role</h1>
    </div>
    <div class="report-actions">
        <a href="{{ route('roles.index') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="report-paper">
    <form method="POST" action="{{ route('roles.store') }}">@csrf
        <div class="mb-3">
            <label class="form-label">Role name</label>
            <input name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Permissions</label>
            <div class="row g-2">
                @foreach($permissions as $permission)
                    <div class="col-md-6">
                        <label class="checkbox-inline">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"> {{ $permission->name }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
