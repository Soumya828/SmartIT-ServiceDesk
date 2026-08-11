@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Create Policy</h3>
    <form method="POST" action="{{ route('deployments.policies.store') }}">
        @csrf
        <div class="card p-3">
            <div class="mb-2"><input name="name" class="form-control" placeholder="Policy name" required></div>
            <div class="mb-2"><textarea name="rules" class="form-control" placeholder="Rules (JSON or description)"></textarea></div>
            <div class="form-check mb-2"><input type="checkbox" name="require_approval" class="form-check-input" id="require_approval" checked><label class="form-check-label" for="require_approval">Require approval</label></div>
            <div class="text-end"><button class="btn btn-primary">Create</button></div>
        </div>
    </form>
</div>
@endsection
