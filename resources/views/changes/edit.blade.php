@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Edit Change Request</h3>
    <form method="POST" action="{{ route('changes.update', $change) }}">
        @csrf
        @method('PUT')
        <div class="card p-3">
            <div class="mb-2"><input name="title" class="form-control" value="{{ $change->title }}" required></div>
            <div class="mb-2"><textarea name="description" class="form-control">{{ $change->description }}</textarea></div>
            <div class="row g-2">
                <div class="col-md-3"><input name="change_type" class="form-control" value="{{ $change->change_type }}"></div>
                <div class="col-md-3"><select name="risk_level" class="form-select"><option value="low" {{ $change->risk_level==='low'?'selected':'' }}>Low</option><option value="medium" {{ $change->risk_level==='medium'?'selected':'' }}>Medium</option><option value="high" {{ $change->risk_level==='high'?'selected':'' }}>High</option></select></div>
                <div class="col-md-3"><input name="planned_start" type="datetime-local" class="form-control" value="{{ $change->planned_start?->format('Y-m-d\TH:i') }}"></div>
                <div class="col-md-3"><input name="planned_end" type="datetime-local" class="form-control" value="{{ $change->planned_end?->format('Y-m-d\TH:i') }}"></div>
            </div>
            <div class="mt-2 text-end"><button class="btn btn-primary">Save</button></div>
        </div>
    </form>
</div>
@endsection
