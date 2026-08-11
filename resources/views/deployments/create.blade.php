@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Schedule Deployment</h3>
    <form method="POST" action="{{ route('deployments.store') }}">
        @csrf
        <div class="card p-3">
            <div class="mb-2">
                <select name="software_package_id" class="form-select" required>
                    <option value="">Select package</option>
                    @foreach($packages as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} {{ $p->version }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2"><input name="scheduled_at" type="datetime-local" class="form-control"></div>
            <div class="mb-2"><input name="targets[]" placeholder="Agent ID (comma separate via multiple inputs)" class="form-control"></div>
            <div class="text-end"><button class="btn btn-primary">Schedule</button></div>
        </div>
    </form>
</div>
@endsection
