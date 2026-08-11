@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Add Patch</h3>
    <form method="POST" action="{{ route('patches.store') }}">
        @csrf
        <div class="card p-3">
            <div class="mb-2"><input name="patch_id" class="form-control" placeholder="Patch ID (e.g., MS-2026-001)" required></div>
            <div class="mb-2"><input name="title" class="form-control" placeholder="Title" required></div>
            <div class="mb-2"><input name="product" class="form-control" placeholder="Product"></div>
            <div class="mb-2"><select name="severity" class="form-select"><option value="normal">Normal</option><option value="important">Important</option><option value="critical">Critical</option></select></div>
            <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
            <div class="text-end"><button class="btn btn-primary">Add</button></div>
        </div>
    </form>
</div>
@endsection
