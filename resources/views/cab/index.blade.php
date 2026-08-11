@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>CAB Approvals</h3>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>Change</th><th>Submitted</th><th></th></tr></thead>
            <tbody>
                @foreach($approvals as $a)
                <tr>
                    <td><a href="{{ route('changes.show', $a->change) }}">{{ $a->change->change_number }} — {{ $a->change->title }}</a></td>
                    <td>{{ $a->created_at->toDateTimeString() }}</td>
                    <td>
                        <form method="POST" action="{{ route('cab.decide', $a) }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="decision" value="approved">
                            <button class="btn btn-sm btn-success">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('cab.decide', $a) }}" class="d-inline ms-1">
                            @csrf
                            <input type="hidden" name="decision" value="rejected">
                            <button class="btn btn-sm btn-danger">Reject</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $approvals->links() }}
    </div>
</div>
@endsection
