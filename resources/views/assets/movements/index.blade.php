@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Asset Movement Logs</h3>
    <div class="card mt-3 p-3">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Asset</th>
                    <th>Event</th>
                    <th>User</th>
                    <th>Location/Dept</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movements as $m)
                <tr>
                    <td>{{ $m->created_at->toDateTimeString() }}</td>
                    <td>@if($m->asset)<a href="{{ route('assets.show', $m->asset) }}">{{ $m->asset->asset_tag }}</a>@else - @endif</td>
                    <td>{{ $m->event_type ?? ($m->returned_at ? 'returned' : 'assigned') }}</td>
                    <td>@if($m->user){{ $m->user->name }}@elseif($m->assignedBy){{ $m->assignedBy->name }}@else - @endif</td>
                    <td>{{ optional($m->location)->name ?? optional($m->department)->name ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($m->notes, 80) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $movements->links() }}
    </div>
</div>
@endsection
