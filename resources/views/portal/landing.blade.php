@extends('layouts.app')

@section('title', $company->name . ' Portal')

@section('content')
<div class="portal-header" style="border-left: 4px solid {{ $company->brand_color ?? '#1d4ed8' }}; padding-left: 1rem; margin-bottom: 2rem;">
    <div class="d-flex align-items-center gap-3">
        @if($company->logo_url)
            <img src="{{ $company->logo_url }}" alt="{{ $company->name }} logo" style="height: 48px; object-fit: contain;" />
        @endif
        <div>
            <h1>{{ $company->name }} Customer Portal</h1>
            <p>Submit a ticket or check existing services for your organization.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card p-4 mb-4">
            <h2>Submit a ticket</h2>
            <form method="POST" action="{{ route('portal.tickets.store', $company->slug) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="6" required>{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Ticket</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 mb-4">
            <h2>Company snapshot</h2>
            <p><strong>Open tickets:</strong> {{ $openTickets }}</p>
            <p><strong>Assets under management:</strong> {{ $assetCount }}</p>
            <p><strong>Support email:</strong> {{ $company->support_email ?? 'Not available' }}</p>
            <p class="text-muted">Your organization can use this portal to reach your MSP support team securely.</p>
        </div>
    </div>
</div>
@endsection
