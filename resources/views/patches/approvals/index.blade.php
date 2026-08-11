@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Patch Approvals</h3>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>Patch</th><th>Requested By</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach($approvals as $a)
                <tr>
                    <td>{{ $a->patch->patch_id }} — {{ $a->patch->title }}</td>
                    <td>{{ optional($a->requester)->name ?? '—' }}</td>
                    <td>{{ $a->status }}</td>
                    <td>
                        <form method="POST" action="{{ route('patches.approvals.decide', $a) }}">@csrf<input type="hidden" name="decision" value="approved"><button class="btn btn-sm btn-success">Approve</button></form>
                        <form method="POST" action="{{ route('patches.approvals.decide', $a) }}" class="mt-1">@csrf<input type="hidden" name="decision" value="rejected"><button class="btn btn-sm btn-danger">Reject</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $approvals->links() }}
    </div>
</div>
@endsection
