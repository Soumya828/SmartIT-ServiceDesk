@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Configuration Items (CIs)</h3>
    <div class="card mt-3 p-3">
        <table class="table table-sm">
            <thead><tr><th>Tag</th><th>Name</th><th>Type</th><th>Asset</th></tr></thead>
            <tbody>
                @foreach($cis as $ci)
                <tr>
                    <td><a href="{{ route('cmdb.cis.show', $ci) }}">{{ $ci->ci_tag }}</a></td>
                    <td>{{ $ci->name }}</td>
                    <td>{{ $ci->ci_type ?? '—' }}</td>
                    <td>@if($ci->asset)<a href="{{ route('assets.show', $ci->asset) }}">{{ $ci->asset->asset_tag }}</a>@else - @endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $cis->links() }}
    </div>
</div>
@endsection
