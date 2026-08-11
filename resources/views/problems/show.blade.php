@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>{{ $problem->problem_number }} — {{ $problem->title }}</h3>
    <div class="card p-3">
        <p>{{ $problem->description }}</p>
        <p><strong>Impact:</strong> {{ $problem->impact }}</p>
        <p><strong>Status:</strong> {{ $problem->status }}</p>
        <p><strong>Detected:</strong> {{ $problem->detected_at?->format('d M Y') }}</p>

        <h6>Root Cause Analysis</h6>
        @foreach($problem->rootCauses as $rc)
            <div class="border rounded p-2 mb-2">
                <strong>{{ $rc->cause }}</strong>
                <div>{{ $rc->analysis }}</div>
            </div>
        @endforeach

        <form method="POST" action="{{ route('problems.root-causes.store', $problem) }}">
            @csrf
            <div class="row g-2">
                <div class="col-md-4"><input name="cause" placeholder="Cause summary" class="form-control" required></div>
                <div class="col-md-6"><input name="analysis" placeholder="Analysis details" class="form-control"></div>
                <div class="col-md-2"><button class="btn btn-sm btn-primary">Add</button></div>
            </div>
        </form>

        <h6 class="mt-3">Known Errors</h6>
        @foreach($problem->knownErrors as $ke)
            <div class="border rounded p-2 mb-2">
                <strong>{{ $ke->error_code }}</strong>
                <div>{{ $ke->description }}</div>
                <div class="text-muted">Workaround: {{ $ke->workaround }}</div>
            </div>
        @endforeach

        <form method="POST" action="{{ route('problems.known-errors.store', $problem) }}">
            @csrf
            <div class="row g-2">
                <div class="col-md-3"><input name="error_code" placeholder="Error code" class="form-control"></div>
                <div class="col-md-5"><input name="description" placeholder="Short description" class="form-control"></div>
                <div class="col-md-3"><input name="workaround" placeholder="Workaround" class="form-control"></div>
                <div class="col-md-1"><button class="btn btn-sm btn-primary">Add</button></div>
            </div>
        </form>

        <h6 class="mt-3">Resolution</h6>
        <form method="POST" action="{{ route('problems.update', $problem) }}">
            @csrf
            @method('PUT')
            <div class="mb-2"><textarea name="resolution_summary" class="form-control" placeholder="Resolution summary">{{ $problem->resolution_summary }}</textarea></div>
            <div class="row g-2"><div class="col-md-3"><input name="resolved_at" type="datetime-local" class="form-control" value="{{ $problem->resolved_at?->format('Y-m-d\TH:i') }}"></div><div class="col-md-3"><select name="status" class="form-select"><option value="open" {{ $problem->status==='open'?'selected':'' }}>Open</option><option value="in_progress" {{ $problem->status==='in_progress'?'selected':'' }}>In Progress</option><option value="resolved" {{ $problem->status==='resolved'?'selected':'' }}>Resolved</option></select></div><div class="col-md-6 text-end"><button class="btn btn-success">Save Resolution</button></div></div>
        </form>
    </div>
</div>
@endsection
