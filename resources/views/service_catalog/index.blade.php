@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Service Catalog Requests</h3>
        <a href="{{ route('service-catalog.create') }}" class="btn btn-primary">New Request</a>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3"><select name="service_type" class="form-select"><option value="">All Services</option>@foreach($serviceTypes as $type)<option value="{{ $type }}"{{ request('service_type') === $type ? ' selected' : '' }}>{{ $type }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="status" class="form-select"><option value="">Status</option>@foreach($statuses as $status)<option value="{{ $status }}"{{ request('status') === $status ? ' selected' : '' }}>{{ $status }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="approval_status" class="form-select"><option value="">Approval</option>@foreach($approvalStatuses as $status)<option value="{{ $status }}"{{ request('approval_status') === $status ? ' selected' : '' }}>{{ $status }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="fulfillment_status" class="form-select"><option value="">Fulfillment</option>@foreach($fulfillmentStatuses as $status)<option value="{{ $status }}"{{ request('fulfillment_status') === $status ? ' selected' : '' }}>{{ $status }}</option>@endforeach</select></div>
        <div class="col-md-3"><button class="btn btn-secondary">Filter</button></div>
    </form>

    <div class="list-group">
        @forelse($requests as $request)
            <a href="{{ route('service-catalog.show', $request) }}" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $request->request_number }}</strong> — {{ $request->service_type }}
                        <div class="text-muted">{{ $request->subject }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-info text-dark">{{ $request->approval_status }}</span>
                        <span class="badge bg-secondary">{{ $request->fulfillment_status }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="list-group-item">No service requests found.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
</div>
@endsection
