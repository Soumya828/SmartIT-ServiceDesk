@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Known Errors</h3>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>Code</th><th>Description</th><th>Workaround</th><th></th></tr></thead>
            <tbody>
                @foreach($knownErrors as $ke)
                <tr>
                    <td>{{ $ke->error_code }}</td>
                    <td>{{ $ke->description }}</td>
                    <td>{{ $ke->workaround }}</td>
                    <td>
                        <form method="POST" action="{{ route('known_errors.destroy', $ke) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $knownErrors->links() }}
    </div>
</div>
@endsection
