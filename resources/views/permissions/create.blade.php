@extends('layouts.app')
@section('title', 'Create permission')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Permissions</div>
        <h1>Create permission</h1>
    </div>
    <div class="report-actions">
        <a href="{{ route('permissions.index') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="report-paper">
    <form method="POST" action="{{ route('permissions.store') }}">@csrf
        <div class="mb-3"><label class="form-label">Permission name</label><input name="name" class="form-control" required></div>
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
