@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Schedule Patch Deployment</h3>
    <form method="POST" action="{{ route('patches.deployments.store') }}">
        @csrf
        <div class="card p-3">
            <div class="mb-2"><select name="patch_id" class="form-select">@foreach($patches as $p)<option value="{{ $p->id }}">{{ $p->patch_id }} — {{ $p->title }}</option>@endforeach</select></div>
            <div class="mb-2"><input name="scheduled_at" type="datetime-local" class="form-control"></div>
            <div class="mb-2"><input name="targets[]" class="form-control" placeholder="Device ID (repeat input for multiple)"></div>
            <div class="text-end"><button class="btn btn-primary">Schedule</button></div>
        </div>
    </form>
</div>
@endsection
