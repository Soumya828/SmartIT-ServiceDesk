@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Submit Service Request</h3>
    <form method="POST" action="{{ route('service-catalog.store') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Service Type</label><select name="service_type" class="form-select">@foreach($serviceTypes as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach</select></div>
        <div class="mb-3"><label class="form-label">Subject</label><input name="subject" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"></textarea></div>
        <div class="mb-3"><label class="form-label">Priority</label><select name="priority_id" class="form-select"><option value="">Default</option>@foreach($priorities as $priority)<option value="{{ $priority->id }}">{{ $priority->name }}</option>@endforeach</select></div>
        <div class="mb-3"><label class="form-label">Assigned To</label><select name="assigned_to" class="form-select"><option value="">Unassigned</option>@foreach(App\Models\User::orderBy('name')->get() as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach</select></div>
        <button class="btn btn-primary">Submit Request</button>
    </form>
</div>
@endsection
