@extends('layouts.app')
@section('title', 'Edit permission')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Permissions</div>
        <h1>Edit permission</h1>
    </div>
    <div class="report-actions">
        <a href="{{ route('permissions.index') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="report-paper">
    <form method="POST" action="{{ route('permissions.update', $permission) }}">@csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Permission name</label>
        <input name="name" class="form-control" value="{{ old('name', $permission->name) }}" required></div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
