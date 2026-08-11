@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Discovered Devices</h3>
    <div class="card mt-3 p-3">
        <table class="table table-sm">
            <thead><tr><th>IP</th><th>MAC</th><th>Hostname</th><th>OS</th><th>Asset</th><th></th></tr></thead>
            <tbody>
                @foreach($devices as $d)
                <tr>
                    <td>{{ $d->ip }}</td>
                    <td>{{ $d->mac ?? '—' }}</td>
                    <td>{{ $d->hostname ?? '—' }}</td>
                    <td>{{ $d->os ?? '—' }}</td>
                    <td>@if($d->asset)<a href="{{ route('assets.show', $d->asset) }}">{{ $d->asset->asset_tag }}</a>@else - @endif</td>
                    <td>
                        @if(!$d->asset)
                        <form method="POST" action="{{ route('network.discovered.add_to_asset', $d) }}">
                            @csrf
                            <select name="asset_id" class="form-select form-select-sm d-inline-block" style="width:180px">
                                <option value="">Select asset</option>
                                @foreach(App\Models\Asset::orderBy('asset_tag')->limit(200)->get() as $a)
                                    <option value="{{ $a->id }}">{{ $a->asset_tag }} — {{ $a->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary">Link</button>
                        </form>
                        @else
                            <span class="text-muted">Linked</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $devices->links() }}
    </div>
</div>
@endsection
