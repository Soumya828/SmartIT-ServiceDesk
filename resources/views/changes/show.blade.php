@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>{{ $change->change_number }} — {{ $change->title }}</h3>
    <div class="card p-3">
        <p><strong>Status:</strong> {{ $change->status }}</p>
        <p><strong>Requested by:</strong> {{ optional($change->requester)->name ?? '-' }}</p>
        <p><strong>Planned:</strong> {{ $change->planned_start?->format('d M Y H:i') ?? '-' }} — {{ $change->planned_end?->format('d M Y H:i') ?? '-' }}</p>
        <h6>Implementation Plan</h6>
        <div class="mb-2">{{ $change->implementation_plan ?? '—' }}</div>
        <h6>Approvals</h6>
        @if($change->approvals->isNotEmpty())
            <ul>
                @foreach($change->approvals as $a)
                    <li>{{ $a->decision }} by {{ optional($a->approver)->name ?? '—' }} @if($a->decided_at) ({{ $a->decided_at->diffForHumans() }}) @endif</li>
                @endforeach
            </ul>
        @else
            <div class="empty-state">No approvals recorded.</div>
        @endif

        <div class="mt-3">
            @if($change->status !== 'closed')
            <form method="POST" action="{{ route('changes.submit', $change) }}" class="d-inline">
                @csrf
                <button class="btn btn-warning">Submit for Approval</button>
            </form>
            <form method="POST" action="{{ route('changes.close', $change) }}" class="d-inline ms-2">
                @csrf
                <button class="btn btn-danger">Close Change</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
