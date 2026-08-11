@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>{{ $request->request_number }} — {{ $request->service_type }}</h3>
            <div class="text-muted">{{ $request->subject }}</div>
        </div>
        <span class="badge bg-info text-dark">{{ $request->approval_status }}</span>
        <span class="badge bg-secondary">{{ $request->fulfillment_status }}</span>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3"><div class="card-body">
                <p>{{ $request->description }}</p>
                <dl class="row">
                    <dt class="col-sm-4">Requester</dt><dd class="col-sm-8">{{ $request->requester->name }}</dd>
                    <dt class="col-sm-4">Assigned To</dt><dd class="col-sm-8">{{ $request->assignedTo?->name ?? 'Unassigned' }}</dd>
                    <dt class="col-sm-4">Priority</dt><dd class="col-sm-8">{{ $request->priority?->name ?? 'Default' }}</dd>
                    <dt class="col-sm-4">Response Due</dt><dd class="col-sm-8">{{ $request->response_due_at?->toDayDateTimeString() ?? 'N/A' }}</dd>
                    <dt class="col-sm-4">Resolution Due</dt><dd class="col-sm-8">{{ $request->resolution_due_at?->toDayDateTimeString() ?? 'N/A' }}</dd>
                    <dt class="col-sm-4">Approved At</dt><dd class="col-sm-8">{{ $request->approved_at?->toDayDateTimeString() ?? 'N/A' }}</dd>
                    <dt class="col-sm-4">Fulfilled At</dt><dd class="col-sm-8">{{ $request->fulfilled_at?->toDayDateTimeString() ?? 'N/A' }}</dd>
                </dl>
            </div></div>

            <div class="card mb-3"><div class="card-body">
                <h5>Approval Actions</h5>
                <form method="POST" action="{{ route('service-catalog.approve', $request) }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">Approval Decision</label><select name="approval_status" class="form-select"><option value="Approved">Approve</option><option value="Rejected">Reject</option></select></div>
                    <div class="mb-3"><label class="form-label">Notes</label><textarea name="approval_notes" class="form-control" rows="3"></textarea></div>
                    <button class="btn btn-success">Submit Approval</button>
                </form>
            </div></div>

            <div class="card"><div class="card-body">
                <h5>Fulfillment Tracking</h5>
                <form method="POST" action="{{ route('service-catalog.fulfill', $request) }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">Fulfillment Status</label><select name="fulfillment_status" class="form-select"><option value="Pending">Pending</option><option value="In Progress">In Progress</option><option value="Fulfilled">Fulfilled</option></select></div>
                    <button class="btn btn-primary">Update Fulfillment</button>
                </form>
            </div></div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3"><div class="card-body">
                <h5>Approvals</h5>
                @foreach($request->approvals as $approval)
                    <div class="mb-2"><strong>{{ $approval->approver->name }}</strong>: {{ $approval->status }}<div class="text-muted">{{ $approval->notes }}</div></div>
                @endforeach
            </div></div>
        </div>
    </div>
</div>
@endsection
