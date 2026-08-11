@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Create Change Request</h3>
    <form method="POST" action="{{ route('changes.store') }}">
        @csrf
        <div class="card p-3">
            <div class="mb-2"><input name="title" class="form-control" placeholder="Title" required></div>
            <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
            <div class="row g-2">
                <div class="col-md-3"><input name="change_type" class="form-control" placeholder="Type"></div>
                <div class="col-md-3"><select name="risk_level" class="form-select"><option value="low">Low</option><option value="medium">Medium</option><option value="high">High</option></select></div>
                <div class="col-md-3"><input name="planned_start" type="datetime-local" class="form-control"></div>
                <div class="col-md-3"><input name="planned_end" type="datetime-local" class="form-control"></div>
            </div>
            <div class="mt-2 text-end"><button class="btn btn-primary">Create</button></div>
        </div>
    </form>
</div>
@endsection
